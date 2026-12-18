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
 * Configurações do tema.
 *
 * @package    theme_fflchmoodletheme
 * @copyright  2026 FFLCH STI
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new admin_settingpage('themesettingfflchmoodletheme', get_string('configtitle', 'theme_fflchmoodletheme'));
    $c = 'theme_fflchmoodletheme';

    $setting = new admin_setting_configselect("$c/paleta", get_string('paleta', $c), get_string('paleta_desc', $c),
        \theme_fflchmoodletheme\paleta::PADRAO, \theme_fflchmoodletheme\paleta::opcoes());
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $settings->add(new admin_setting_configtext("$c/nome", get_string('nome', $c), get_string('nome_desc', $c), '', PARAM_TEXT));

    $settings->add(new admin_setting_configtext("$c/slogan", get_string('slogan', $c), get_string('slogan_desc', $c), '', PARAM_TEXT));

    $settings->add(new admin_setting_configselect("$c/cabecalho", get_string('cabecalho', $c), get_string('cabecalho_desc', $c),
        'inicio', [
            'inicio' => get_string('cabecalho_inicio', $c),
            'todas' => get_string('cabecalho_todas', $c),
            'nenhuma' => get_string('cabecalho_nenhuma', $c),
        ]));

    $setting = new admin_setting_scsscode("$c/scsspre", get_string('scsspre', $c), get_string('scsspre_desc', $c), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_scsscode("$c/scss", get_string('scss', $c), get_string('scss_desc', $c), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);
}
