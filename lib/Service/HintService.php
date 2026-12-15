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
use OCP\IAppConfig;
use OCP\IUser;

/**
 * Per user: "enabled" (eligible for hints) and one "seen_<hint>" flag per hint.
 * New accounts are enabled on first login. Accounts without "enabled" are
 * classified once against the optional "hints_cutoff" (unix timestamp).
 */
class HintService {

	public const HINTS = ['add_button', 'share_button', 'share_dialog', 'navigation', 'photos', 'albums'];

	public const DEFAULT_MIN_VIEWPORT = 768;

	private const KEY_ENABLED = 'enabled';
	private const KEY_SEEN_PREFIX = 'seen_';

	public function __construct(
		private IUserConfig $userConfig,
		private IAppConfig $appConfig,
	) {
	}

	public function isEnabled(IUser $user): bool {
		$userId = $user->getUID();
		$stored = $this->getStoredEnabled($userId);
		if ($stored !== null) {
			return $stored;
		}

		$enabled = $this->isNewByCutoff($user);
		if ($enabled !== null) {
			$this->userConfig->setValueBool($userId, Application::APP_ID, self::KEY_ENABLED, $enabled);
		}
		return $enabled ?? false;
	}

	public function getStoredEnabled(string $userId): ?bool {
		if (!$this->userConfig->hasKey($userId, Application::APP_ID, self::KEY_ENABLED)) {
			return null;
		}
		return $this->userConfig->getValueBool($userId, Application::APP_ID, self::KEY_ENABLED);
	}

	/** Null while no cutoff is configured. An unknown first login (<= 0) counts as an existing account. */
	public function isNewByCutoff(IUser $user): ?bool {
		$cutoff = $this->getCutoff();
		return $cutoff > 0 ? $user->getFirstLogin() >= $cutoff : null;
	}

	/**
	 * @return list<string>
	 */
	public function getPendingHints(IUser $user): array {
		if (!$this->isEnabled($user)) {
			return [];
		}

		return array_values(array_filter(
			self::HINTS,
			fn (string $hint): bool => !$this->isSeen($user->getUID(), $hint),
		));
	}

	public function isKnownHint(string $hint): bool {
		return in_array($hint, self::HINTS, true);
	}

	public function isSeen(string $userId, string $hint): bool {
		return $this->userConfig->getValueBool($userId, Application::APP_ID, self::KEY_SEEN_PREFIX . $hint);
	}

	public function markSeen(string $userId, string $hint): void {
		$this->userConfig->setValueBool($userId, Application::APP_ID, self::KEY_SEEN_PREFIX . $hint, true);
	}

	/** Enables hints and shows every hint again at its trigger. */
	public function reset(string $userId): void {
		$this->userConfig->setValueBool($userId, Application::APP_ID, self::KEY_ENABLED, true);
		foreach (self::HINTS as $hint) {
			$this->userConfig->deleteUserConfig($userId, Application::APP_ID, self::KEY_SEEN_PREFIX . $hint);
		}
	}

	/** Stops all hints; the seen flags are kept. */
	public function disable(string $userId): void {
		$this->userConfig->setValueBool($userId, Application::APP_ID, self::KEY_ENABLED, false);
	}

	public function getCutoff(): int {
		return $this->appConfig->getValueInt(Application::APP_ID, 'hints_cutoff', 0);
	}

	public function getMinViewportWidth(): int {
		return $this->appConfig->getValueInt(Application::APP_ID, 'min_viewport', self::DEFAULT_MIN_VIEWPORT);
	}
}
