<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Service;

use OCA\NMC_Onboarding\AppInfo\Application;
use OCP\AppFramework\Services\IInitialState;
use OCP\IUser;
use OCP\Util;

class AssetLoader {

	public function __construct(
		private HintService $hintService,
		private IInitialState $initialState,
	) {
	}

	/**
	 * @param 'files'|'photos' $page
	 */
	public function load(IUser $user, string $page, ?string $afterApp = null): void {
		$pendingHints = $this->hintService->getPendingHints($user);
		if ($pendingHints === []) {
			return;
		}

		$this->initialState->provideInitialState('page', $page);
		$this->initialState->provideInitialState('pendingHints', $pendingHints);
		$this->initialState->provideInitialState('minViewportWidth', $this->hintService->getMinViewportWidth());

		Util::addScript(Application::APP_ID, Application::APP_ID . '-main', $afterApp ?? 'core');
		Util::addStyle(Application::APP_ID, Application::APP_ID . '-style');
	}
}
