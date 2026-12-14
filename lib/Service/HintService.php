<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Service;

use OCA\NMC_Onboarding\AppInfo\Application;
use OCP\Config\IUserConfig;

/**
 * A hint is shown only while its user value is "pending". Users without a value
 * (accounts that existed before this app) never see hints until they are reset.
 */
class HintService {

	public const HINTS = ['add_button', 'share_button'];

	private const PENDING = 'pending';
	private const SEEN = 'seen';

	public function __construct(
		private IUserConfig $userConfig,
	) {
	}

	/**
	 * @return list<string>
	 */
	public function getPendingHints(string $userId): array {
		return array_values(array_filter(
			self::HINTS,
			fn (string $hint): bool => $this->userConfig->getValueString($userId, Application::APP_ID, $hint) === self::PENDING,
		));
	}

	public function isKnownHint(string $hint): bool {
		return in_array($hint, self::HINTS, true);
	}

	public function markSeen(string $userId, string $hint): void {
		$this->userConfig->setValueString($userId, Application::APP_ID, $hint, self::SEEN);
	}

	public function reset(string $userId): void {
		foreach (self::HINTS as $hint) {
			$this->userConfig->setValueString($userId, Application::APP_ID, $hint, self::PENDING);
		}
	}
}
