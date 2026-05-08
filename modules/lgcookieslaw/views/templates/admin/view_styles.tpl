{**
 * Copyright 2025 LÍNEA GRÁFICA E.C.E S.L.
 *
 * @author    Línea Gráfica E.C.E. S.L.
 * @copyright Lineagrafica.es - Línea Gráfica E.C.E. S.L. all rights reserved.
 * @license   https://www.apache.org/licenses/LICENSE-2.0
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * https://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *}

{literal}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} {
    display: none;
    z-index: 10000001;
    position: fixed;
    left: 0;
    width: 100%;
    padding: 16px 0;
    color: #FFF;
    font-family: 'Noto Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
    line-height: 20px;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} a {
    text-decoration: none;
    cursor: pointer;
    font-size: 15px;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} a:hover {
    text-decoration: none;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} .lgcookieslaw-link-container {
    margin-top: 8px;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} .lgcookieslaw-link-container a.lgcookieslaw-link:not(:first-child) {
    margin-left: 7px;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal}.lgcookieslaw-banner-top {
    top: 0;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal}.lgcookieslaw-banner-bottom {
    bottom: 0;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal}.lgcookieslaw-banner-floating {
    width: 40%;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal}.lgcookieslaw-banner-floating > .container {
    display: table-cell;
}
@media only screen and (max-width: 767px) {
    .lgcookieslaw-banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} .container {
        padding: 15px !important;
        width: 100%;
    }
}
@media only screen and (min-width: 768px) {
    .lgcookieslaw-banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} .container {
        vertical-align: middle;
        max-width: 100%;
        margin: auto;
    }
}

#lgcookieslaw_fixed_button,
.lgcookieslaw-banner-{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} {
    background-color: rgba({/literal}{$lgcookieslaw_banner_bg_color|escape:'html':'UTF-8'}{literal});
    color: {/literal}{$lgcookieslaw_banner_font_color|escape:'html':'UTF-8'}{literal} !important;
    -webkit-box-shadow: 0px 1px 5px 0px {/literal}{$lgcookieslaw_banner_shadow_color|escape:'html':'UTF-8'}{literal};
    -moz-box-shadow: 0px 1px 5px 0px {/literal}{$lgcookieslaw_banner_shadow_color|escape:'html':'UTF-8'}{literal};
    box-shadow: 0px 1px 5px 0px {/literal}{$lgcookieslaw_banner_shadow_color|escape:'html':'UTF-8'}{literal};
}
#lgcookieslaw_fixed_button svg {
    fill: {/literal}{$lgcookieslaw_fixed_button_svg_color|escape:'html':'UTF-8'}{literal};
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} .lgcookieslaw-banner-message p {
    color: {/literal}{$lgcookieslaw_banner_font_color|escape:'html':'UTF-8'}{literal} !important;
}
#lgcookieslaw_banner_{/literal}{$lgcookieslaw_id_banner|escape:'html':'UTF-8'}{literal} .lgcookieslaw-banner-message a {
    color: {/literal}{$lgcookieslaw_banner_font_color|escape:'html':'UTF-8'}{literal} !important;
    border-bottom: 1px solid {/literal}{$lgcookieslaw_banner_font_color|escape:'html':'UTF-8'}{literal};
}
.lgcookieslaw-modal-header {
    border-top: 4px solid {/literal}{$lgcookieslaw_accept_button_bg_color|escape:'html':'UTF-8'}{literal} !important;
}
.lgcookieslaw-slider-checked {
    box-shadow: 0 0 1px {/literal}{$lgcookieslaw_accept_button_bg_color|escape:'html':'UTF-8'}{literal} !important;
}
.lgcookieslaw-button-container .lgcookieslaw-accept-button,
.lgcookieslaw-modal .lgcookieslaw-accept-button,
.lgcookieslaw-modal .lgcookieslaw-badge,
.lgcookieslaw-slider.lgcookieslaw-slider-checked {
    color: {/literal}{$lgcookieslaw_accept_button_font_color|escape:'html':'UTF-8'}{literal} !important;
    background: {/literal}{$lgcookieslaw_accept_button_bg_color|escape:'html':'UTF-8'}{literal} !important;
    border-color: {/literal}{$lgcookieslaw_accept_button_bg_color|escape:'html':'UTF-8'}{literal} !important;
}
.lgcookieslaw-button-container .lgcookieslaw-reject-button,
.lgcookieslaw-modal .lgcookieslaw-reject-button {
    color: {/literal}{$lgcookieslaw_reject_button_font_color|escape:'html':'UTF-8'}{literal} !important;
    background: {/literal}{$lgcookieslaw_reject_button_bg_color|escape:'html':'UTF-8'}{literal} !important;
}
{/literal}
