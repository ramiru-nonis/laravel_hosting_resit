<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApiController extends Controller
{
    /**
     * Public endpoint to list all products.
     */
    public function products(Request $request)
    {
        $query = Product::with('mainImage');
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        return response()->json($query->get());
    }

    public function product(int $id)
    {
        $product = Product::with('images')->find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json($product);
    }

    public function register(Request $request)
    {
        $request->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Authenticate a user and return a Sanctum token.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Protected endpoint to view current user's orders.
     */
    public function orders(Request $request)
    {
        return response()->json($request->user()->orders()->with('product')->get());
    }

    /**
     * Admin only endpoint to see all system statistics via API.
     */
    public function stats(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'revenue' => Order::selectRaw('SUM(price * quantity) as total')->value('total') ?? 0,
        ]);
    }

    // Cart Endpoints
    public function getCart(Request $request)
    {
        $items = \App\Models\Cart::where('customerID', $request->user()->id)
            ->with('product.mainImage')
            ->get();
        return response()->json($items);
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $cartItem = \App\Models\Cart::where('customerID', $user->id)
            ->where('productID', $request->product_id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            $cartItem = \App\Models\Cart::create([
                'customerID' => $user->id,
                'productID' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return response()->json($cartItem, 201);
    }

    public function removeFromCart(Request $request, int $id)
    {
        \App\Models\Cart::where('customerID', $request->user()->id)
            ->where('id', $id)
            ->delete();
            
        return response()->json(['message' => 'Removed from cart']);
    }

    // Checkout Endpoint
    public function checkout(Request $request)
    {
        $user = $request->user();
        $items = \App\Models\Cart::where('customerID', $user->id)->with('product')->get();

        if ($items->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        foreach ($items as $item) {
            \App\Models\Order::create([
                'customerID' => $user->id,
                'productID' => $item->productID,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
                'status' => 'pending',
            ]);

            $product = $item->product;
            $product->stock -= $item->quantity;
            $product->save();
        }

        \App\Models\Cart::where('customerID', $user->id)->delete();

        return response()->json(['message' => 'Checkout successful']);
    }

    // User Endpoints
    public function updateUser(Request $request)
    {
        $user = $request->user();
        
        $request->validate([
            'firstName' => 'string|max:255',
            'lastName' => 'string|max:255',
            'email' => 'string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['firstName', 'lastName', 'email']));

        return response()->json($user);
    }

    // Billing Endpoints
    public function getBilling(Request $request)
    {
        $billing = $request->user()->billing;
        return response()->json($billing ?: ['message' => 'No billing info found']);
    }

    public function updateBilling(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
            'apartment' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'zipcode' => 'required|string|max:20',
        ]);

        $user = $request->user();
        $billing = $user->billing ?? new \App\Models\Billing(['customerID' => $user->id]);
        
        $billing->address = $request->address;
        $billing->apartment = $request->apartment;
        $billing->city = $request->city;
        $billing->country = $request->country;
        $billing->zipcode = $request->zipcode;
        
        $billing->save();

        return response()->json($billing);
    }

    // Admin Product Management
    public function storeProduct(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'brand'       => 'required|string|max:255',
            'model_name'  => 'required|string|max:255',
            'category'    => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'status'      => 'required|in:active,inactive',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['adminID'] = $request->user()->id;

        $path = $request->file('image')->store('cellario_products', 'cloudinary');
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('cloudinary');
        $imagePath = $disk->url($path);

        unset($data['image']);

        $product = Product::create($data);
        $product->images()->create([
            'image_path' => $imagePath,
            'is_main'    => true,
        ]);

        return response()->json($product->load('images'), 201);
    }

    public function updateProduct(Request $request, int $id)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $data = $request->validate([
            'brand'       => 'required|string|max:255',
            'model_name'  => 'required|string|max:255',
            'category'    => 'required|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'status'      => 'required|in:active,inactive',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('cellario_products', 'cloudinary');
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk('cloudinary');
            $imagePath = $disk->url($path);
            $product->images()->where('is_main', true)->update(['is_main' => false]);
            $product->images()->create([
                'image_path' => $imagePath,
                'is_main'    => true,
            ]);
        }

        unset($data['image']);

        $product->update($data);

        return response()->json($product->load('images'));
    }

    public function deleteProduct(Request $request, int $id)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
