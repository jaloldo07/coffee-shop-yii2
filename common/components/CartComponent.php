<?php

namespace common\components;

use Yii;
use yii\base\Component;
use common\models\Cart as CartModel;
use common\models\Product;
use common\models\ProductSize;

/**
 * Cart Component
 * Manages shopping cart operations
 */
class CartComponent extends Component
{
    private $_sessionId;
    private $_items;

    /**
     * Initialize cart
     */
    public function init()
    {
        parent::init();
        $this->_sessionId = Yii::$app->session->getId();
    }

    /**
     * Get cart items
     */
    public function getItems()
    {
        if ($this->_items === null) {
            $this->_items = CartModel::getCartItems($this->_sessionId);
        }
        return $this->_items;
    }

    /**
     * Get item count
     */
    public function getCount()
    {
        return CartModel::getCartCount($this->_sessionId);
    }

    /**
     * Get cart total
     */
    public function getTotal()
    {
        return CartModel::getCartTotal($this->_sessionId);
    }

    /**
     * Add item to cart
     */
    public function add($productId, $productSizeId = null, $quantity = 1)
    {
        $result = CartModel::addItem($this->_sessionId, $productId, $productSizeId, $quantity);
        $this->_items = null; // Reset cache
        return $result;
    }

    /**
     * Update item quantity
     */
    public function update($id, $quantity)
    {
        $result = CartModel::updateQuantity($id, $quantity);
        $this->_items = null; // Reset cache
        return $result;
    }

    /**
     * Remove item
     */
    public function remove($id)
    {
        $result = CartModel::removeItem($id);
        $this->_items = null; // Reset cache
        return $result;
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        $result = CartModel::clearCart($this->_sessionId);
        $this->_items = null; // Reset cache
        return $result;
    }

    /**
     * Check if cart is empty
     */
    public function isEmpty()
    {
        return $this->getCount() == 0;
    }
}
