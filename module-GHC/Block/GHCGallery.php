<?php
namespace \Ecell\GHC\Block;

use \Magento\Framework\View\Element\Template as Template;

class GHCGallery extends extends Template
{
    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context
    )
    {
        parent::__construct($context);
    }

    public function getMessage() {
        return __('Hello!');
    }
}
