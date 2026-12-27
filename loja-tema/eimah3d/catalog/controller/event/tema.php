<?php
namespace Opencart\Catalog\Controller\Extension\Eimah3d\Event;
/**
 * Troca o topo e o rodapé de todas as páginas da loja, e a página inicial, pelos do visual Ei Mah 3D.
 * O miolo das outras páginas continua sendo do OpenCart e só recebe o loja.css.
 */
class Tema extends \Opencart\System\Engine\Controller {
	private const WHATSAPP = 'https://wa.me/5585987212189?text=';

	public function header(string &$route, array &$data): void {
		if (!$this->config->get('theme_eimah_status')) {
			return;
		}

		$css = 'extension/eimah3d/catalog/view/stylesheet/loja.css';

		$data['tema_css'] = $css . '?v=' . filemtime(DIR_OPENCART . $css);
		$data['tema_imagem'] = 'extension/eimah3d/catalog/view/image/';

		$route = 'extension/eimah3d/common/header';
	}

	public function footer(string &$route, array &$data): void {
		if (!$this->config->get('theme_eimah_status')) {
			return;
		}

		$data['tema_imagem'] = 'extension/eimah3d/catalog/view/image/';
		$data['tema_whatsapp'] = self::WHATSAPP . rawurlencode('Olá! Vim pela loja do site e quero tirar uma dúvida.');
		$data['tema_ano'] = date('Y');

		$route = 'extension/eimah3d/common/footer';
	}

	public function home(string &$route, array &$data): void {
		if (!$this->config->get('theme_eimah_status')) {
			return;
		}

		$data['tema_imagem'] = 'extension/eimah3d/catalog/view/image/';
		$data['tema_whatsapp'] = self::WHATSAPP . rawurlencode('Olá! Vim pela loja do site e quero fazer um orçamento.');

		$route = 'extension/eimah3d/common/home';
	}
}
