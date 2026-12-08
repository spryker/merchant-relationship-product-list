<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\MerchantRelationshipProductList\Communication\Plugin\ProductList;

use Generated\Shared\Transfer\CustomerProductListCollectionTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductListExtension\Dependency\Plugin\CustomerProductListCollectionExpanderPluginInterface;

/**
 * @method \Spryker\Zed\MerchantRelationshipProductList\Business\MerchantRelationshipProductListFacadeInterface getFacade()
 * @method \Spryker\Zed\MerchantRelationshipProductList\Business\MerchantRelationshipProductListBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\MerchantRelationshipProductList\MerchantRelationshipProductListConfig getConfig()
 */
class MerchantRelationshipCustomerProductListCollectionExpanderPlugin extends AbstractPlugin implements CustomerProductListCollectionExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Requires `CustomerTransfer.companyUserTransfer.companyBusinessUnit.idCompanyBusinessUnit` to add product lists.
     * - Returns the collection unchanged when the customer has no company user or the company user has no business unit.
     * - Adds the IDs of the product lists of the merchant relationships that the business unit is assigned to, by product list type.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\CustomerTransfer $customerTransfer
     * @param \Generated\Shared\Transfer\CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
     *
     * @return \Generated\Shared\Transfer\CustomerProductListCollectionTransfer
     */
    public function expand(
        CustomerTransfer $customerTransfer,
        CustomerProductListCollectionTransfer $customerProductListCollectionTransfer
    ): CustomerProductListCollectionTransfer {
        return $this->getBusinessFactory()
            ->createCustomerExpander()
            ->expandCustomerProductListCollection($customerTransfer, $customerProductListCollectionTransfer);
    }
}
