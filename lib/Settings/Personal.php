<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Settings;

use OCA\NMC_Onboarding\AppInfo\Application;
use OCA\NMC_Onboarding\Service\HintService;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IUserSession;
use OCP\Settings\ISettings;
use OCP\Util;

class Personal implements ISettings {

	public function __construct(
		private HintService $hintService,
		private IUserSession $userSession,
	) {
	}

	public function getForm(): TemplateResponse {
		$user = $this->userSession->getUser();

		Util::addScript(Application::APP_ID, Application::APP_ID . '-settings');
		Util::addStyle(Application::APP_ID, Application::APP_ID . '-style');
		return new TemplateResponse(Application::APP_ID, 'personal', [
			'showTips' => $user !== null && $this->hintService->getPendingHints($user) !== [],
		]);
	}

	/** The "appearance" section is registered by nmcsettings. */
	public function getSection(): string {
		return 'appearance';
	}

	public function getPriority(): int {
		return 60;
	}
}
