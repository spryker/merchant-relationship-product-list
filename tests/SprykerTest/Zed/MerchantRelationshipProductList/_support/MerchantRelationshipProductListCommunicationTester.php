<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantRelationshipProductList;

use Codeception\Actor;
use Generated\Shared\Transfer\CompanyBusinessUnitCollectionTransfer;
use Generated\Shared\Transfer\CompanyBusinessUnitTransfer;
use Generated\Shared\Transfer\CompanyUserTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Generated\Shared\Transfer\MerchantRelationshipTransfer;
use Generated\Shared\Transfer\ProductListTransfer;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = null)
 *
 * @SuppressWarnings(PHPMD)
 */
class MerchantRelationshipProductListCommunicationTester extends Actor
{
    use _generated\MerchantRelationshipProductListCommunicationTesterActions;

    public function haveCompanyBusinessUnitWithCompany(): CompanyBusinessUnitTransfer
    {
        return $this->haveCompanyBusinessUnit([
            CompanyBusinessUnitTransfer::FK_COMPANY => $this->haveCompany()->getIdCompanyOrFail(),
        ]);
    }

    public function haveProductListAssignedToCompanyBusinessUnit(
        CompanyBusinessUnitTransfer $companyBusinessUnitTransfer,
        string $productListType
    ): ProductListTransfer {
        $merchantRelationshipTransfer = $this->haveMerchantRelationship([
            MerchantRelationshipTransfer::MERCHANT => $this->haveMerchant()->toArray(),
            MerchantRelationshipTransfer::OWNER_COMPANY_BUSINESS_UNIT => $companyBusinessUnitTransfer->toArray(),
            MerchantRelationshipTransfer::ASSIGNEE_COMPANY_BUSINESS_UNITS => (new CompanyBusinessUnitCollectionTransfer())
                ->addCompanyBusinessUnit($companyBusinessUnitTransfer)
                ->toArray(),
        ]);

        $productListTransfer = $this->haveProductList([ProductListTransfer::TYPE => $productListType]);
        $productListTransfer->setFkMerchantRelationship($merchantRelationshipTransfer->getIdMerchantRelationshipOrFail());

        return $this->getLocator()->productList()->facade()->saveProductList($productListTransfer);
    }

    public function createCustomerOfCompanyBusinessUnit(CompanyBusinessUnitTransfer $companyBusinessUnitTransfer): CustomerTransfer
    {
        return (new CustomerTransfer())->setCompanyUserTransfer(
            (new CompanyUserTransfer())->setCompanyBusinessUnit($companyBusinessUnitTransfer),
        );
    }
}
