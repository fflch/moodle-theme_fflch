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

namespace theme_fflchmoodletheme\output;

/**
 * Renderer do tema: dados da identidade FFLCH para os templates e o cabeçalho com os logos.
 *
 * Os métodos sem parâmetros podem ser usados nos templates como {{output.fflch_...}}.
 *
 * @package    theme_fflchmoodletheme
 * @copyright  2026 FFLCH STI
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /** @var string[] Layouts que mostram o cabeçalho com os logos quando a configuração é "inicio". */
    const LAYOUTS_INICIO = ['frontpage', 'mydashboard', 'mycourses'];

    /**
     * Cabeçalho com os logos (como no portal de docentes) antes do cabeçalho da página.
     *
     * @return string
     */
    public function full_header() {
        return $this->fflch_cabecalho() . parent::full_header();
    }

    /**
     * Cabeçalho com logo da FFLCH, slogan, nome do site e logo da USP.
     *
     * @return string HTML, vazio se a página não deve mostrá-lo
     */
    public function fflch_cabecalho(): string {
        $modo = get_config('theme_fflchmoodletheme', 'cabecalho') ?: 'inicio';
        if ($modo === 'nenhuma' || ($modo === 'inicio' && !in_array($this->page->pagelayout, self::LAYOUTS_INICIO))) {
            return '';
        }
        return $this->render_from_template('theme_fflchmoodletheme/cabecalho', $this->fflch_contexto());
    }

    /**
     * Dados comuns aos templates do tema.
     *
     * @return array
     */
    public function fflch_contexto(): array {
        global $CFG;
        return [
            'homeurl' => $CFG->wwwroot . '/',
            'slogan' => $this->fflch_slogan(),
            'nome' => $this->fflch_nome(),
            'logofflch' => $this->fflch_logo_fflch(),
            'logousp' => $this->fflch_logo_usp(),
        ];
    }

    /**
     * Texto acima do nome do site.
     *
     * @return string
     */
    public function fflch_slogan(): string {
        $slogan = trim((string) get_config('theme_fflchmoodletheme', 'slogan'));
        return $slogan !== '' ? format_string($slogan) : get_string('sloganpadrao', 'theme_fflchmoodletheme');
    }

    /**
     * Nome do site no cabeçalho: o da configuração do tema ou o nome completo do site.
     *
     * @return string
     */
    public function fflch_nome(): string {
        global $SITE;
        $nome = trim((string) get_config('theme_fflchmoodletheme', 'nome'));
        if ($nome === '') {
            $nome = $SITE->fullname;
        }
        return format_string($nome, true, ['context' => \context_system::instance()]);
    }

    /**
     * Endereço do logo da FFLCH.
     *
     * @return string
     */
    public function fflch_logo_fflch(): string {
        return $this->image_url('logo_fflch', 'theme_fflchmoodletheme')->out(false);
    }

    /**
     * Endereço do logo da USP.
     *
     * @return string
     */
    public function fflch_logo_usp(): string {
        return $this->image_url('usp', 'theme_fflchmoodletheme')->out(false);
    }

    /**
     * Ano atual, para o rodapé.
     *
     * @return string
     */
    public function fflch_ano(): string {
        return date('Y');
    }
}
