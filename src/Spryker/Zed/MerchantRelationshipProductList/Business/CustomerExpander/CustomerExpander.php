<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipProductList\Business\CustomerExpander;

use Generated\Shared\Transfer\CompanyBusinessUnitTransfer;
use Generated\Shared\Transfer\CustomerProductListCollectionTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Zed\MerchantRelationshipProductList\Business\ProductList\ProductListReaderInterface;

class CustomerExpander implements CustomerExpanderInterface
{
    /**
     * @var string
     */
    protected const TYPE_WHITELIST = 'whitelist';

    /**
     * @var \Spryker\Zed\MerchantRelationshipProductList\Business\ProductList\ProductListReaderInterface
     */
    protected $productListReader;

    public function __construct(
        ProductListReaderInterface $productListReader
    ) {
        $this->productListReader = $productListReader;
    }

    public function expandCustomerTransferWithProductListIds(CustomerTransfer $customerTransfer): CustomerTransfer
    {
        $companyBusinessUnitTransfer = $this->findCompanyBusinessUnit($customerTransfer);

        if ($companyBusinessUnitTransfer === null) {
            return $customerTransfer;
        }

        return $customerTransfer->setCustomerProductListCollection(
            $this->addProductListIds($companyBusinessUnitTransfer, new CustomerProductListCollectionTransfer()),
        );
    }

    public function expandCustomerProductListCollection(
        CustomerTransfer $customerTransfer,
        CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
    ): CustomerProductListCollectionTransfer {
        $companyBusinessUnitTransfer = $this->findCompanyBusinessUnit($customerTransfer);

        if ($companyBusinessUnitTransfer === null) {
            return $customerProductListCollectionTransfer;
        }

        return $this->addProductListIds($companyBusinessUnitTransfer, $customerProductListCollectionTransfer);
    }

    protected function findCompanyBusinessUnit(CustomerTransfer $customerTransfer): ?CompanyBusinessUnitTransfer
    {
        $companyBusinessUnitTransfer = $customerTransfer->getCompanyUserTransfer()?->getCompanyBusinessUnit();

        if ($companyBusinessUnitTransfer === null || !$companyBusinessUnitTransfer->getIdCompanyBusinessUnit()) {
            return null;
        }

        return $companyBusinessUnitTransfer;
    }

    protected function addProductListIds(
        CompanyBusinessUnitTransfer $companyBusinessUnitTransfer,
        CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
    ): CustomerProductListCollectionTransfer {
        $productListCollectionTransfer = $this->productListReader->getProductListCollectionByIdCompanyBusinessUnit($companyBusinessUnitTransfer);

        foreach ($productListCollectionTransfer->getProductLists() as $productListTransfer) {
            if ($productListTransfer->getType() === static::TYPE_WHITELIST) {
                $customerProductListCollectionTransfer->addWhitelistId($productListTransfer->getIdProductList());

                continue;
            }

            $customerProductListCollectionTransfer->addBlacklistId($productListTransfer->getIdProductList());
        }

        return $customerProductListCollectionTransfer;
    }
}
