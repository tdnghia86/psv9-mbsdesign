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

namespace PrestaShop\Module\ChangeProductCreationDate\CQRS\CommandHandler;

use PrestaShop\Module\ChangeProductCreationDate\CQRS\Command\UpdateProductCreationDateCommand;
use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\DataHandler\ProductFormDataHandler;
use PrestaShopException;

/**
 * Handles product creation date update command (admin product page v2)
 */
final class UpdateProductCreationDateCommandHandler
{
    /**
     * @param UpdateProductCreationDateCommand $command
     *
     * @see ProductFormDataHandler::create()
     */
    public function handle(UpdateProductCreationDateCommand $command): void
    {
        $productId = $command->getProductId()->getValue();
        $newDate = $command->getCreationDate();

        if (!empty($productId) && \Validate::isDate($newDate)) {
            $module = \Module::getInstanceByName('changeproductcreationdate');
            $update = $module->updateProductCreationDate($productId, $newDate);
            if (false === $update['result']) {
                throw new PrestaShopException($update['msg']);
            }
        }
    }
}