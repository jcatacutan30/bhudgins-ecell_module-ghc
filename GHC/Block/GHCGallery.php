<?php
namespace Ecell\GHC\Block;

class GHCGallery extends \Magento\Catalog\Block\Product\View\AbstractView
{
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context
    )
	{
		parent::__construct($context);
	}

	public function getMessage()
	{
		return __('Hello!');
	}
}
