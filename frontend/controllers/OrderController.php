<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use common\models\Order;
use common\models\OrderItem;
use common\models\Cart;
use common\models\Settings;

/**
 * Order controller
 */
class OrderController extends BaseController
{
    /**
     * Checkout page
     */
    public function actionCheckout()
    {
        $sessionId = Yii::$app->session->getId();
        $cartItems = Cart::getCartItems($sessionId);
        
        if (empty($cartItems)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Your cart is empty.'));
            return $this->redirect(['/cart/index']);
        }
        
        $model = new Order();
        // $model->scenario = 'checkout';
        
        if ($model->load(Yii::$app->request->post())) {  
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                // Calculate totals
                $subtotal = Cart::getCartTotal($sessionId);
                $deliveryFee = $this->calculateDeliveryFee($subtotal);
                $discountAmount = 0; // TODO: Implement promotion logic
                $totalAmount = $subtotal + $deliveryFee - $discountAmount;
                
                $model->subtotal = $subtotal;
                $model->delivery_fee = $deliveryFee;
                $model->discount_amount = $discountAmount;
                $model->total_amount = $totalAmount;
                $model->status = Order::STATUS_PENDING;
                $model->payment_status = Order::PAYMENT_STATUS_PENDING;
                
                if (!$model->save()) {
                    throw new \Exception('Failed to save order.');
                }
                
                // Save order items
                foreach ($cartItems as $cartItem) {
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $model->id;
                    $orderItem->product_id = $cartItem->product_id;
                    $orderItem->product_size_id = $cartItem->product_size_id;
                    $orderItem->product_name = $cartItem->product->getName();
                    $orderItem->product_size_name = $cartItem->productSize ? $cartItem->productSize->getSizeName() : null;
                    $orderItem->price = $cartItem->price;
                    $orderItem->quantity = $cartItem->quantity;
                    $orderItem->subtotal = $cartItem->getSubtotal();
                    
                    if (!$orderItem->save()) {
                        throw new \Exception('Failed to save order item.');
                    }
                }
                
                // Clear cart
                Cart::clearCart($sessionId);
                
                $transaction->commit();
                
                Yii::$app->session->setFlash('success', Yii::t('app', 'Your order has been placed successfully!'));
                return $this->redirect(['success', 'order_number' => $model->order_number]);
                
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', Yii::t('app', 'Failed to place order. Please try again.'));
            }
        }
        
        // Get delivery settings
        $minOrderAmount = Settings::get('min_order_amount', 0);
        $subtotal = Cart::getCartTotal($sessionId);
        $deliveryFee = $this->calculateDeliveryFee($subtotal);
        
        return $this->render('checkout', [
            'model' => $model,
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'minOrderAmount' => $minOrderAmount,
        ]);
    }

    /**
     * Order success page
     */
    public function actionSuccess($order_number)
    {
        $order = Order::findOne(['order_number' => $order_number]);
        
        if (!$order) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested order does not exist.'));
        }
        
        return $this->render('success', [
            'order' => $order,
        ]);
    }

    /**
     * Track order
     */
    public function actionTrack($order_number = null)
    {
        $order = null;
        
        if ($order_number) {
            $order = Order::findOne(['order_number' => $order_number]);
        } elseif (Yii::$app->request->isPost) {
            $orderNumber = Yii::$app->request->post('order_number');
            $phone = Yii::$app->request->post('phone');
            
            if ($orderNumber && $phone) {
                $order = Order::findOne([
                    'order_number' => $orderNumber,
                    'customer_phone' => $phone,
                ]);
                
                if (!$order) {
                    Yii::$app->session->setFlash('error', Yii::t('app', 'Order not found. Please check your order number and phone number.'));
                }
            }
        }
        
        return $this->render('track', [
            'order' => $order,
        ]);
    }

    /**
     * Calculate delivery fee
     */
    private function calculateDeliveryFee($subtotal)
    {
        $deliveryFee = floatval(Settings::get('delivery_fee', 0));
        $freeDeliveryAbove = floatval(Settings::get('free_delivery_above', 0));
        
        if ($freeDeliveryAbove > 0 && $subtotal >= $freeDeliveryAbove) {
            return 0;
        }
        
        return $deliveryFee;
    }
}