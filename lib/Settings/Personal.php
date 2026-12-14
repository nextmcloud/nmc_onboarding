<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Settings;

use OCA\NMC_Onboarding\AppInfo\Application;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\Settings\ISettings;
use OCP\Util;

class Personal implements ISettings {

	public function getForm(): TemplateResponse {
		Util::addScript(Application::APP_ID, Application::APP_ID . '-settings');
		Util::addStyle(Application::APP_ID, Application::APP_ID . '-style');
		return new TemplateResponse(Application::APP_ID, 'personal');
	}

	/** The "appearance" section is registered by nmcsettings. */
	public function getSection(): string {
		return 'appearance';
	}

	public function getPriority(): int {
		return 60;
	}
}
