<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Product;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Database\QueryException;
use Exception;

class CartWishlistController extends Controller
{
    // Add to Cart
    public function addToCart(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity'   => 'nullable|integer|min:1'
            ]);

            $user = JWTAuth::parseToken()->authenticate();

            $cart = Cart::updateOrCreate(
                ['user_id' => $user->id, 'product_id' => $request->product_id],
                ['quantity' => $request->quantity ?? 1]
            );

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'data' => $cart
            ], 200);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } catch (QueryException $e) {
            return response()->json(['error' => 'Database error', 'details' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to add product to cart', 'details' => $e->getMessage()], 500);
        }
    }

    // Remove from Cart
    public function removeFromCart(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id'
            ]);

            $user = JWTAuth::parseToken()->authenticate();

            $deleted = Cart::where('user_id', $user->id)
                           ->where('product_id', $request->product_id)
                           ->delete();

            return response()->json([
                'success' => true,
                'message' => $deleted ? 'Product removed from cart' : 'Product not found in cart'
            ], $deleted ? 200 : 404);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } catch (QueryException $e) {
            return response()->json(['error' => 'Database error', 'details' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to remove product from cart', 'details' => $e->getMessage()], 500);
        }
    }

    // Add to Wishlist
    public function addToWishlist(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id'
            ]);

            $user = JWTAuth::parseToken()->authenticate();

            $wishlist = Wishlist::firstOrCreate([
                'user_id' => $user->id,
                'product_id' => $request->product_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product added to wishlist',
                'data' => $wishlist
            ], 200);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } catch (QueryException $e) {
            return response()->json(['error' => 'Database error', 'details' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to add product to wishlist', 'details' => $e->getMessage()], 500);
        }
    }

    // Remove from Wishlist
    public function removeFromWishlist(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id'
            ]);

            $user = JWTAuth::parseToken()->authenticate();

            $deleted = Wishlist::where('user_id', $user->id)
                               ->where('product_id', $request->product_id)
                               ->delete();

            return response()->json([
                'success' => true,
                'message' => $deleted ? 'Product removed from wishlist' : 'Product not found in wishlist'
            ], $deleted ? 200 : 404);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } catch (QueryException $e) {
            return response()->json(['error' => 'Database error', 'details' => $e->getMessage()], 500);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to remove product from wishlist', 'details' => $e->getMessage()], 500);
        }
    }

    // View Cart
    public function cartList()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            //  dd($user);
             
            $cart = Cart::with(['product.images'])->where('user_id', $user->id)->get();

            // Transform images to full URL
            $cart->transform(function ($item) {
                if ($item->product && $item->product->images) {
                    $item->product->images->transform(function ($image) {
                        $image->url = $image->image_path ? asset('storage/app/public/' . $image->image_path) : null;
                        return $image;
                    });
                }
                return $item;
            });

            return response()->json([
                'success' => true,
                'data' => $cart
            ], 200);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to fetch cart', 'details' => $e->getMessage()], 500);
        }
    }

    // View Wishlist
    public function wishlist()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            $wishlist = Wishlist::with(['product.images'])->where('user_id', $user->id)->get();

            // Transform images to full URL
            $wishlist->transform(function ($item) {
                if ($item->product && $item->product->images) {
                    $item->product->images->transform(function ($image) {
                        $image->url = $image->image_path ? asset('storage/app/public/' . $image->image_path) : null;
                        return $image;
                    });
                }
                return $item;
            });

            return response()->json([
                'success' => true,
                'data' => $wishlist
            ], 200);

        } catch (JWTException $e) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => 'Failed to fetch wishlist', 'details' => $e->getMessage()], 500);
        }
    }
}
