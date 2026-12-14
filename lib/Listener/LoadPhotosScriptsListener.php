<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Listener;

use OCA\NMC_Onboarding\Service\AssetLoader;
use OCP\AppFramework\Http\Events\BeforeTemplateRenderedEvent;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\IUserSession;

/**
 * @template-implements IEventListener<BeforeTemplateRenderedEvent>
 */
class LoadPhotosScriptsListener implements IEventListener {

	public function __construct(
		private AssetLoader $assetLoader,
		private IUserSession $userSession,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof BeforeTemplateRenderedEvent || !$event->isLoggedIn()) {
			return;
		}

		$response = $event->getResponse();
		if ($response->getApp() !== 'photos' || $response->getTemplateName() !== 'main') {
			return;
		}

		$user = $this->userSession->getUser();
		if ($user !== null) {
			$this->assetLoader->load($user, 'photos', 'photos');
		}
	}
}
