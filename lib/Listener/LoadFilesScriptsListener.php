<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Listener;

use OCA\Files\Event\LoadAdditionalScriptsEvent;
use OCA\NMC_Onboarding\AppInfo\Application;
use OCA\NMC_Onboarding\Service\HintService;
use OCP\AppFramework\Services\IInitialState;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\IUserSession;
use OCP\Util;

/**
 * @template-implements IEventListener<LoadAdditionalScriptsEvent>
 */
class LoadFilesScriptsListener implements IEventListener {

	public function __construct(
		private HintService $hintService,
		private IInitialState $initialState,
		private IUserSession $userSession,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof LoadAdditionalScriptsEvent) {
			return;
		}

		$user = $this->userSession->getUser();
		if ($user === null) {
			return;
		}

		$pendingHints = $this->hintService->getPendingHints($user);
		if ($pendingHints === []) {
			return;
		}

		$this->initialState->provideInitialState('pendingHints', $pendingHints);
		$this->initialState->provideInitialState('minViewportWidth', $this->hintService->getMinViewportWidth());

		Util::addScript(Application::APP_ID, Application::APP_ID . '-main', 'files');
		Util::addStyle(Application::APP_ID, Application::APP_ID . '-style');
	}
}
