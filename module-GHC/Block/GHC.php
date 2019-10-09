<?php

namespace Ecell\GHC\Block;

class GHC extends \Magento\Framework\View\Element\Template {

    protected $_ghcData = null;
    /**
     * @param Context $context
     * @param Data $catalogData
     * @param array $data
     */
    public function __construct(Context $context, Data $ghcData, array $data = [])
    {
        $this->_ghcData = $ghcData;
        parent::__construct($context, $data);
    }
}
