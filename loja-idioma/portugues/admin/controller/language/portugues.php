<?php
namespace Opencart\Admin\Controller\Extension\Portugues\Language;
/**
 * Português do Brasil: liga os textos deste pacote ao idioma pt-br da loja.
 */
class Portugues extends \Opencart\System\Engine\Controller {
	private const CODE = 'pt-br';

	// Nomes que o OpenCart guarda no banco. Só troca os que ainda estão com o texto original em inglês.
	private const NAMES = [
		'stock_status' => [
			'Out Of Stock' => 'Sem estoque',
			'2-3 Days'     => '2 a 3 dias',
			'In Stock'     => 'Em estoque',
			'Pre-Order'    => 'Sob encomenda'
		],
		'order_status' => [
			'Pending'           => 'Pendente',
			'Processing'        => 'Em preparação',
			'Shipped'           => 'Enviado',
			'Complete'          => 'Concluído',
			'Canceled'          => 'Cancelado',
			'Denied'            => 'Negado',
			'Canceled Reversal' => 'Cancelamento revertido',
			'Failed'            => 'Falhou',
			'Refunded'          => 'Reembolsado',
			'Reversed'          => 'Estornado',
			'Chargeback'        => 'Contestado',
			'Expired'           => 'Expirado',
			'Processed'         => 'Processado',
			'Voided'            => 'Anulado'
		],
		'return_status' => [
			'Pending'           => 'Pendente',
			'Awaiting Products' => 'Aguardando os produtos',
			'Complete'          => 'Concluída'
		],
		'return_reason' => [
			'Dead On Arrival'              => 'Chegou sem funcionar',
			'Received Wrong Item'          => 'Recebi o item errado',
			'Order Error'                  => 'Erro no pedido',
			'Faulty, please supply details' => 'Com defeito (dê detalhes)',
			'Other, please supply details' => 'Outro (dê detalhes)'
		],
		'return_action' => [
			'Waiting for return' => 'Aguardando a devolução',
			'Credit Issued'      => 'Crédito concedido',
			'Replacement Sent'   => 'Substituto enviado',
			'Refunded'           => 'Reembolsado'
		],
		'subscription_status' => [
			'Pending'   => 'Pendente',
			'Active'    => 'Ativa',
			'Expired'   => 'Expirada',
			'Suspended' => 'Suspensa',
			'Cancelled' => 'Cancelada',
			'Failed'    => 'Falhou',
			'Denied'    => 'Negada'
		],
		'country_description' => [
			'Brazil' => 'Brasil'
		]
	];

	private const PAGES = [
		'About Us'               => 'Sobre nós',
		'Terms &amp; Conditions' => 'Termos e condições',
		'Privacy Policy'         => 'Política de privacidade',
		'Delivery Information'   => 'Informações de entrega'
	];

	public function index(): void {
		$this->load->language('extension/portugues/language/portugues');

		$this->document->setTitle($this->language->get('heading_title'));

		$token = 'user_token=' . $this->session->data['user_token'];

		$data['breadcrumbs'] = [
			['text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', $token)],
			['text' => $this->language->get('text_extension'), 'href' => $this->url->link('marketplace/extension', $token . '&type=language')],
			['text' => $this->language->get('heading_title'), 'href' => $this->url->link('extension/portugues/language/portugues', $token)]
		];

		$data['back'] = $this->url->link('marketplace/extension', $token . '&type=language');

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/portugues/language/portugues', $data));
	}

	public function install(): void {
		if (!$this->user->hasPermission('modify', 'extension/language')) {
			return;
		}

		$this->load->model('localisation/language');

		$language_info = $this->model_localisation_language->getLanguageByCode(self::CODE);

		if ($language_info) {
			$language_id = (int)$language_info['language_id'];

			$this->model_localisation_language->editLanguage($language_id, array_merge($language_info, ['extension' => 'portugues']));
		} else {
			$language_id = $this->model_localisation_language->addLanguage([
				'name'       => 'Português',
				'code'       => self::CODE,
				'locale'     => 'pt-BR',
				'extension'  => 'portugues',
				'status'     => 1,
				'sort_order' => 1
			]);
		}

		$this->translateNames($language_id);

		$this->load->model('setting/setting');
		$this->model_setting_setting->editSetting('language_portugues', ['language_portugues_status' => 1]);
	}

	// O idioma continua cadastrado, para não apagar os textos de produtos e páginas em português.
	public function uninstall(): void {
		if (!$this->user->hasPermission('modify', 'extension/language')) {
			return;
		}

		$this->load->model('localisation/language');

		$language_info = $this->model_localisation_language->getLanguageByCode(self::CODE);

		if ($language_info && $language_info['extension'] == 'portugues') {
			$this->model_localisation_language->editLanguage((int)$language_info['language_id'], array_merge($language_info, ['extension' => '']));
		}
	}

	private function translateNames(int $language_id): void {
		foreach (self::NAMES as $table => $names) {
			foreach ($names as $from => $to) {
				$this->db->query("UPDATE `" . DB_PREFIX . $table . "` SET `name` = '" . $this->db->escape($to) . "' WHERE `language_id` = '" . $language_id . "' AND `name` = '" . $this->db->escape($from) . "'");
			}

			$this->cache->delete(str_replace('_description', '', $table));
		}

		foreach (self::PAGES as $from => $to) {
			foreach (['title', 'meta_title'] as $column) {
				$this->db->query("UPDATE `" . DB_PREFIX . "information_description` SET `" . $column . "` = '" . $this->db->escape($to) . "' WHERE `language_id` = '" . $language_id . "' AND `" . $column . "` = '" . $this->db->escape($from) . "'");
			}
		}

		$this->cache->delete('information');
	}
}
