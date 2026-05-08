<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

declare(strict_types=1);

namespace PrestaShop\Module\ChangeProductCreationDate\Form\Modifier;


use PrestaShop\Module\ChangeProductCreationDate\CQRS\CommandHandler\UpdateProductCreationDateCommandHandler;
use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\ProductId;
use PrestaShopBundle\Form\FormBuilderModifier;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use PrestaShopBundle\Form\Admin\Type\DatePickerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class ProductFormModifier
{
    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * @var FormBuilderModifier
     */
    private $formBuilderModifier;

    /**
     * @var ChangeProductCreationDate
     * Module instance
     */
    private $module;

    /**
     * @param TranslatorInterface $translator
     * @param FormBuilderModifier $formBuilderModifier
     */
    public function __construct(
        TranslatorInterface $translator,
        FormBuilderModifier $formBuilderModifier
    ) {
        $this->translator = $translator;
        $this->formBuilderModifier = $formBuilderModifier;
        $this->module = \Module::getInstanceByName('changeproductcreationdate');
    }

    /**
     * @param ProductId|null $productId
     * @param FormBuilderInterface $productFormBuilder
     */
    public function modify(
        ?ProductId $productId,
        FormBuilderInterface $productFormBuilder
    ): void {
        $id = $productId ? $productId->getValue() : null;
        $product = new \Product((int)$id);
        $this->modifyOptionsTab($product, $productFormBuilder);
    }

    /**
     * @param Product $product
     * @param FormBuilderInterface $productFormBuilder
     *
     * @see UpdateProductCreationDateCommandHandler to check how the field is handled on form POST
     */
    private function modifyOptionsTab(\Product $product, FormBuilderInterface $productFormBuilder): void
    {
        $optionsTabFormBuilder = $productFormBuilder->get('options');
        $this->formBuilderModifier->addBefore(
            $optionsTabFormBuilder,
            'visibility',
            'creation_date',
            DatePickerType::class,
            [
                // you can remove the label if you dont need it by passing 'label' => false
                'label' => $this->translator->trans('Change product creation date', [], 'Modules.Changeproductcreationdate.Admin'),
                'label_tag_name' => 'h3',
                'attr' => [
                    'placeholder' => $this->translator->trans('Select new creation date', [], 'Modules.Changeproductcreationdate.Admin'),
                    'style' => 'max-width:320px'
                ],
                'data' => $this->module->getProductCreationDate($product),
                'empty_data' => '0000-00-00',
                'form_theme' => '@PrestaShop/Admin/TwigTemplateForm/prestashop_ui_kit_base.html.twig',
            ]
        );
    }
}