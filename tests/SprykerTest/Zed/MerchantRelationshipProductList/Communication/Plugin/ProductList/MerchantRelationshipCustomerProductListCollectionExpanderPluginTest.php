<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\MerchantRelationshipProductList\Communication\Plugin\ProductList;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CompanyBusinessUnitTransfer;
use Generated\Shared\Transfer\CompanyUserTransfer;
use Generated\Shared\Transfer\CustomerProductListCollectionTransfer;
use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Zed\MerchantRelationshipProductList\Communication\Plugin\ProductList\MerchantRelationshipCustomerProductListCollectionExpanderPlugin;
use SprykerTest\Zed\MerchantRelationshipProductList\MerchantRelationshipProductListCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group MerchantRelationshipProductList
 * @group Communication
 * @group Plugin
 * @group ProductList
 * @group MerchantRelationshipCustomerProductListCollectionExpanderPluginTest
 * Add your own group annotations below this line
 */
class MerchantRelationshipCustomerProductListCollectionExpanderPluginTest extends Unit
{
    protected const string TYPE_WHITELIST = 'whitelist';

    protected const string TYPE_BLACKLIST = 'blacklist';

    protected const int ID_EXISTING_WHITELIST = 2147483601;

    protected MerchantRelationshipProductListCommunicationTester $tester;

    public function testExpandAddsProductListsOfTheBusinessUnitByTypeAndKeepsExistingIds(): void
    {
        // Arrange
        $companyBusinessUnitTransfer = $this->tester->haveCompanyBusinessUnitWithCompany();
        $whitelistTransfer = $this->tester->haveProductListAssignedToCompanyBusinessUnit($companyBusinessUnitTransfer, static::TYPE_WHITELIST);
        $blacklistTransfer = $this->tester->haveProductListAssignedToCompanyBusinessUnit($companyBusinessUnitTransfer, static::TYPE_BLACKLIST);

        // Act
        $customerProductListCollectionTransfer = (new MerchantRelationshipCustomerProductListCollectionExpanderPlugin())->expand(
            $this->tester->createCustomerOfCompanyBusinessUnit($companyBusinessUnitTransfer),
            (new CustomerProductListCollectionTransfer())->addWhitelistId(static::ID_EXISTING_WHITELIST),
        );

        // Assert
        $this->assertSame([static::ID_EXISTING_WHITELIST, $whitelistTransfer->getIdProductListOrFail()], $customerProductListCollectionTransfer->getWhitelistIds());
        $this->assertSame([$blacklistTransfer->getIdProductListOrFail()], $customerProductListCollectionTransfer->getBlacklistIds());
    }

    public function testExpandReturnsCollectionUnchangedWhenCustomerHasNoCompanyUser(): void
    {
        // Arrange
        $customerProductListCollectionTransfer = (new CustomerProductListCollectionTransfer())->addWhitelistId(static::ID_EXISTING_WHITELIST);

        // Act
        $customerProductListCollectionTransfer = (new MerchantRelationshipCustomerProductListCollectionExpanderPlugin())
            ->expand(new CustomerTransfer(), $customerProductListCollectionTransfer);

        // Assert
        $this->assertSame([static::ID_EXISTING_WHITELIST], $customerProductListCollectionTransfer->getWhitelistIds());
        $this->assertSame([], $customerProductListCollectionTransfer->getBlacklistIds());
    }

    public function testExpandReturnsCollectionUnchangedWhenCompanyUserHasNoBusinessUnit(): void
    {
        // Arrange
        $customerTransfer = (new CustomerTransfer())->setCompanyUserTransfer(new CompanyUserTransfer());

        // Act
        $customerProductListCollectionTransfer = (new MerchantRelationshipCustomerProductListCollectionExpanderPlugin())
            ->expand($customerTransfer, (new CustomerProductListCollectionTransfer())->addBlacklistId(static::ID_EXISTING_WHITELIST));

        // Assert
        $this->assertSame([static::ID_EXISTING_WHITELIST], $customerProductListCollectionTransfer->getBlacklistIds());
        $this->assertSame([], $customerProductListCollectionTransfer->getWhitelistIds());
    }

    public function testExpandReturnsCollectionUnchangedWhenBusinessUnitHasNoId(): void
    {
        // Arrange
        $customerTransfer = (new CustomerTransfer())->setCompanyUserTransfer(
            (new CompanyUserTransfer())->setCompanyBusinessUnit(new CompanyBusinessUnitTransfer()),
        );

        // Act
        $customerProductListCollectionTransfer = (new MerchantRelationshipCustomerProductListCollectionExpanderPlugin())
            ->expand($customerTransfer, (new CustomerProductListCollectionTransfer())->addWhitelistId(static::ID_EXISTING_WHITELIST));

        // Assert
        $this->assertSame([static::ID_EXISTING_WHITELIST], $customerProductListCollectionTransfer->getWhitelistIds());
        $this->assertSame([], $customerProductListCollectionTransfer->getBlacklistIds());
    }
}
