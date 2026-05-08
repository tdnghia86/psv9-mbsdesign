{*
* 2007-2024 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author     PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2024 PrestaShop SA
*  @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

<div class="modal fade" id="{$modal.modal_id|escape:'htmlall':'UTF-8'}" tabindex="-1">
  <div class="modal-dialog {if isset($modal.modal_class)}{$modal.modal_class|escape:'htmlall':'UTF-8'}{/if}">
    <div class="modal-content">
      {if isset($modal.modal_title)}
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">{$modal.modal_title nofilter}</h4>
        </div>
      {/if}

      {$modal.modal_content nofilter}

      {if isset($modal.modal_actions)}
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">{l s='Close' d='Admin.Actions'}</button>
          {foreach $modal.modal_actions as $action}
            {if $action.type == 'link'}
              <a href="{$action.href|escape:'htmlall':'UTF-8'}" class="btn {$action.class|escape:'htmlall':'UTF-8'}">{$action.label|escape:'htmlall':'UTF-8'}</a>
            {elseif $action.type == 'button'}
              <button type="button" value="{$action.value|escape:'htmlall':'UTF-8'}" class="btn {$action.class|escape:'htmlall':'UTF-8'}">
                {$action.label|escape:'htmlall':'UTF-8'}
              </button>
            {/if}
          {/foreach}
        </div>
      {/if}
    </div>
  </div>
</div>
