<?php
namespace Ecell\GHC\Block;

class GHCGallery extends \Magento\Catalog\Block\Product\View\AbstractView
{
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\Stdlib\ArrayUtils $arrayUtils
    )
	{
		parent::__construct($context, $arrayUtils);
	}

	public function getMessage()
	{
		return __('Hello!');
	}
}
