<?php

namespace Ecell\GHCTheme\Block\Html;

class User extends \Magento\Framework\View\Element\Template
{
	protected $_storeManager;
	protected $_session;

	public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
		\Magento\Customer\Model\Session $session,
		\Magento\Store\Model\StoreManagerInterface $storeManager,
        array $data = []
    ) {

		$this->_session = $session;
		$this->_storeManager = $storeManager;

        parent::__construct($context, $data);
    }

	public function getLoginURL() {
		return $this->getUrl('customer/account/login');
	}

	public function isLoggedIn() {
		return $this->_session->isLoggedIn();
	}

	public function getCartURL() {
		return $this->getURL('checkout/cart');
	}

	public function getCartItemsCount() {

		$helper = $this->helper('\Magento\Checkout\Helper\Cart');
		return $helper->getItemsQty();
	}

}
