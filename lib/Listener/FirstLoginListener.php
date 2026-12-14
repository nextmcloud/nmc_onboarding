<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Listener;

use OCA\NMC_Onboarding\Service\HintService;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\UserFirstTimeLoggedInEvent;

/**
 * @template-implements IEventListener<UserFirstTimeLoggedInEvent>
 */
class FirstLoginListener implements IEventListener {

	public function __construct(
		private HintService $hintService,
	) {
	}

	public function handle(Event $event): void {
		if (!$event instanceof UserFirstTimeLoggedInEvent) {
			return;
		}

		$this->hintService->reset($event->getUser()->getUID());
	}
}
