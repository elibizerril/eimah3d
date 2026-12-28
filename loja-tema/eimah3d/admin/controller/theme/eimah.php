<?php
namespace Opencart\Admin\Controller\Extension\Eimah3d\Theme;
/**
 * Tema Ei Mah 3D: liga/desliga o visual do site na loja.
 * O arquivo se chama "eimah" (sem 3d) porque o OpenCart procura "eimah_3d.php" quando há número no nome.
 */
class Eimah extends \Opencart\System\Engine\Controller {
	private const EVENTS = [
		'header' => 'catalog/view/common/header/before',
		'footer' => 'catalog/view/common/footer/before',
		'home'   => 'catalog/view/common/home/before'
	];

	public function index(): void {
		$this->load->language('extension/eimah3d/theme/eimah');

		$this->document->setTitle($this->language->get('heading_title'));

		$store_id = (int)($this->request->get['store_id'] ?? 0);
		$token = 'user_token=' . $this->session->data['user_token'];

		$data['breadcrumbs'] = [
			['text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', $token)],
			['text' => $this->language->get('text_extension'), 'href' => $this->url->link('marketplace/extension', $token . '&type=theme')],
			['text' => $this->language->get('heading_title'), 'href' => $this->url->link('extension/eimah3d/theme/eimah', $token . '&store_id=' . $store_id)]
		];

		$data['save'] = $this->url->link('extension/eimah3d/theme/eimah.save', $token . '&store_id=' . $store_id);
		$data['back'] = $this->url->link('marketplace/extension', $token . '&type=theme');

		$this->load->model('setting/setting');

		$data['theme_eimah_status'] = $this->model_setting_setting->getValue('theme_eimah_status', $store_id);

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/eimah3d/theme/eimah', $data));
	}

	public function save(): void {
		$this->load->language('extension/eimah3d/theme/eimah');

		$json = [];

		if (!$this->user->hasPermission('modify', 'extension/eimah3d/theme/eimah')) {
			$json['error'] = $this->language->get('error_permission');
		} else {
			$this->load->model('setting/setting');

			$this->model_setting_setting->editSetting('theme_eimah', [
				'theme_eimah_status' => (int)!empty($this->request->post['theme_eimah_status'])
			], (int)($this->request->get['store_id'] ?? 0));

			$json['success'] = $this->language->get('text_success');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

	// Ao instalar, o visual já entra ligado na loja principal.
	public function install(): void {
		if (!$this->user->hasPermission('modify', 'extension/theme')) {
			return;
		}

		$this->load->model('setting/event');

		foreach (self::EVENTS as $method => $trigger) {
			$code = 'eimah3d_' . $method;

			$this->model_setting_event->deleteEventByCode($code);
			$this->model_setting_event->addEvent([
				'code'        => $code,
				'description' => 'Tema Ei Mah 3D',
				'trigger'     => $trigger,
				'action'      => 'extension/eimah3d/event/tema.' . $method,
				'status'      => true,
				'sort_order'  => 0
			]);
		}

		$this->load->model('setting/setting');
		$this->model_setting_setting->editSetting('theme_eimah', ['theme_eimah_status' => 1]);
	}

	public function uninstall(): void {
		if (!$this->user->hasPermission('modify', 'extension/theme')) {
			return;
		}

		$this->load->model('setting/event');

		foreach (array_keys(self::EVENTS) as $method) {
			$this->model_setting_event->deleteEventByCode('eimah3d_' . $method);
		}
	}
}
