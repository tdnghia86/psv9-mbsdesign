<?php
/**
 * NOTICE OF LICENSE
 *
 * This file is licenced under the Software License Agreement.
 * With the purchase or the installation of the software in your application
 * you accept the licence agreement.
 *
 * You must not modify, adapt or create derivative works of this source code
 *
 *  @author    Frederic Moreau
 *  @copyright 2020 -2023 BeComWeb
 *  @license   LICENSE.txt
 */

declare(strict_types=1);

namespace PrestaShop\Module\ChangeProductCreationDate\CQRS\CommandBuilder;

use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;
use PrestaShop\PrestaShop\Core\Domain\Shop\ValueObject\ShopConstraint;
use PrestaShop\Module\ChangeProductCreationDate\CQRS\Command\UpdateProductCreationDateCommand;
use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\CommandBuilder\Product\ProductCommandsBuilderInterface;

/**
 * Build CQRS command that will save new product creation date
 */
final class ProductCreationDateCommandsBuilder implements ProductCommandsBuilderInterface
{
    public function buildCommands(ProductId $productId, array $formData, ShopConstraint $singleShopConstraint): array
    {
        $command = null;
        if (isset($formData['options']['creation_date'])) {
            $command = $this->getCommand($command, $productId->getValue())->setCreationDate($formData['options']['creation_date']);
        }

        return null !== $command ? [$command] : [];
    }

    private function getCommand(?UpdateProductCreationDateCommand $existingCommand, int $productId): UpdateProductCreationDateCommand
    {
        if (null !== $existingCommand) {
            return $existingCommand;
        }

        return new UpdateProductCreationDateCommand($productId);
    }
}