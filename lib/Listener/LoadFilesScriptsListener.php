<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Listener;

use OCA\Files\Event\LoadAdditionalScriptsEvent;
use OCA\NMC_Onboarding\Service\AssetLoader;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\IUserSession;

/**
 * @template-implements IEventListener<LoadAdditionalScriptsEvent>
 */
class LoadFilesScriptsListener implements IEventListener {

	public function __construct(
		private AssetLoader $assetLoader,
		private IUserSession $userSession,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof LoadAdditionalScriptsEvent) {
			return;
		}

		$user = $this->userSession->getUser();
		if ($user !== null) {
			$this->assetLoader->load($user, 'files', 'files');
		}
	}
}
