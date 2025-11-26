<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use common\models\Cart;
use common\models\Product;
use common\models\ProductSize;

/**
 * Cart controller
 */
class CartController extends BaseController
{
    /**
     * Display cart
     */
    public function actionIndex()
    {
        $sessionId = Yii::$app->session->getId();
        $items = Cart::getCartItems($sessionId);
        $subtotal = Cart::getCartTotal($sessionId);
        
        // Calculate delivery fee
        $deliveryFee = $this->calculateDeliveryFee($subtotal);
        
        // Calculate total
        $total = $subtotal + $deliveryFee;
        
        return $this->render('index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $total,
        ]);
    }

    /**
     * Add item to cart
     */
    public function actionAdd()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $productId = Yii::$app->request->post('product_id');
        $productSizeId = Yii::$app->request->post('product_size_id');
        $quantity = Yii::$app->request->post('quantity', 1);
        
        if (!$productId) {
            return ['success' => false, 'message' => Yii::t('app', 'Invalid product.')];
        }
        
        // Verify product exists
        $product = Product::findOne(['id' => $productId, 'status' => Product::STATUS_ACTIVE]);
        if (!$product) {
            return ['success' => false, 'message' => Yii::t('app', 'Product not found.')];
        }
        
        // Verify size if provided
        if ($productSizeId) {
            $size = ProductSize::findOne(['id' => $productSizeId, 'product_id' => $productId, 'status' => ProductSize::STATUS_ACTIVE]);
            if (!$size) {
                return ['success' => false, 'message' => Yii::t('app', 'Product size not found.')];
            }
        }
        
        $sessionId = Yii::$app->session->getId();
        $result = Cart::addItem($sessionId, $productId, $productSizeId, $quantity);
        
        if ($result) {
            $cartCount = Cart::getCartCount($sessionId);
            return [
                'success' => true,
                'message' => Yii::t('app', 'Product added to cart.'),
                'cartCount' => $cartCount,
            ];
        } else {
            return ['success' => false, 'message' => Yii::t('app', 'Failed to add product to cart.')];
        }
    }

    /**
     * Update cart item quantity
     */
    public function actionUpdate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $id = Yii::$app->request->post('id');
        $quantity = Yii::$app->request->post('quantity', 1);
        
        if (!$id) {
            return ['success' => false, 'message' => Yii::t('app', 'Invalid cart item.')];
        }
        
        $result = Cart::updateQuantity($id, $quantity);
        
        if ($result) {
            $sessionId = Yii::$app->session->getId();
            $cartCount = Cart::getCartCount($sessionId);
            $cartTotal = Cart::getCartTotal($sessionId);
            
            // Get updated item
            $item = Cart::findOne($id);
            $itemSubtotal = $item ? $item->getSubtotal() : 0;
            
            return [
                'success' => true,
                'message' => Yii::t('app', 'Cart updated.'),
                'cartCount' => $cartCount,
                'cartTotal' => $cartTotal,
                'itemSubtotal' => $itemSubtotal,
            ];
        } else {
            return ['success' => false, 'message' => Yii::t('app', 'Failed to update cart.')];
        }
    }

    /**
     * Remove item from cart
     */
    public function actionRemove()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        $id = Yii::$app->request->post('id');
        
        if (!$id) {
            return ['success' => false, 'message' => Yii::t('app', 'Invalid cart item.')];
        }
        
        $result = Cart::removeItem($id);
        
        if ($result) {
            $sessionId = Yii::$app->session->getId();
            $cartCount = Cart::getCartCount($sessionId);
            $cartTotal = Cart::getCartTotal($sessionId);
            
            return [
                'success' => true,
                'message' => Yii::t('app', 'Item removed from cart.'),
                'cartCount' => $cartCount,
                'cartTotal' => $cartTotal,
            ];
        } else {
            return ['success' => false, 'message' => Yii::t('app', 'Failed to remove item.')];
        }
    }

    /**
     * Clear cart
     */
    public function actionClear()
    {
        $sessionId = Yii::$app->session->getId();
        Cart::clearCart($sessionId);
        
        Yii::$app->session->setFlash('success', Yii::t('app', 'Cart cleared.'));
        return $this->redirect(['index']);
    }

    /**
     * Calculate delivery fee
     */
    private function calculateDeliveryFee($subtotal)
    {
        $deliveryFee = floatval(\common\models\Settings::get('delivery_fee', 0));
        $freeDeliveryAbove = floatval(\common\models\Settings::get('free_delivery_above', 0));
        
        if ($freeDeliveryAbove > 0 && $subtotal >= $freeDeliveryAbove) {
            return 0;
        }
        
        return $deliveryFee;
    }
}
