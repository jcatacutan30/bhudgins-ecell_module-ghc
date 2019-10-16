<?php
namespace Ecell\GHC\Block;

class GHCGallery extends \Magento\Catalog\Block\Product\View\AbstractView
{
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Framework\Stdlib\ArrayUtils $arrayUtils,
        array $data = []
    )
	{
		parent::__construct($context, $arrayUtils, $data);
	}

	public function getMessage()
	{
		return __('Hello!');
	}
}
