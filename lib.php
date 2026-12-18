<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Funções do tema: montam o SCSS a partir do Boost.
 *
 * @package    theme_fflchmoodletheme
 * @copyright  2026 FFLCH STI
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * SCSS principal: o preset padrão do Boost seguido das regras deste tema.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_fflchmoodletheme_get_main_scss_content($theme) {
    global $CFG;

    $scss = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $scss .= "\n" . file_get_contents(__DIR__ . '/scss/post.scss');

    return $scss;
}

/**
 * SCSS que vem antes do Boost: as cores da paleta e as variáveis do tema.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_fflchmoodletheme_get_pre_scss($theme) {
    $cores = \theme_fflchmoodletheme\paleta::atual($theme);

    $scss = '';
    foreach ($cores as $nome => $valor) {
        if ($nome !== 'nome') {
            $scss .= '$fflch-' . $nome . ': ' . $valor . ";\n";
        }
    }
    $scss .= file_get_contents(__DIR__ . '/scss/pre.scss');

    if (!empty($theme->settings->scsspre)) {
        $scss .= "\n" . $theme->settings->scsspre;
    }

    return $scss;
}

/**
 * SCSS extra, colado no fim pelas configurações do tema.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_fflchmoodletheme_get_extra_scss($theme) {
    return !empty($theme->settings->scss) ? $theme->settings->scss : '';
}

/**
 * CSS usado se o SCSS ainda não pôde ser compilado (instalação, por exemplo).
 *
 * @return string
 */
function theme_fflchmoodletheme_get_precompiled_css() {
    global $CFG;
    return file_get_contents($CFG->dirroot . '/theme/boost/style/moodle.css');
}
