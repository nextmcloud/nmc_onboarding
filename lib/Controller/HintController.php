<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Controller;

use OCA\NMC_Onboarding\Service\HintService;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http;
use OCP\AppFramework\Http\Attribute\FrontpageRoute;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\DataResponse;
use OCP\IRequest;

class HintController extends Controller {

	public function __construct(
		string $appName,
		IRequest $request,
		private HintService $hintService,
		private ?string $userId,
	) {
		parent::__construct($appName, $request);
	}

	#[NoAdminRequired]
	#[FrontpageRoute(verb: 'POST', url: '/hints/{hint}/seen')]
	public function markSeen(string $hint): DataResponse {
		if ($this->userId === null) {
			return new DataResponse([], Http::STATUS_UNAUTHORIZED);
		}

		if (!$this->hintService->isKnownHint($hint)) {
			return new DataResponse([], Http::STATUS_BAD_REQUEST);
		}

		$this->hintService->markSeen($this->userId, $hint);
		return new DataResponse([]);
	}

	/** Enabling shows every hint again at its trigger, disabling stops them. */
	#[NoAdminRequired]
	#[FrontpageRoute(verb: 'PUT', url: '/hints/enabled')]
	public function setEnabled(bool $enabled): DataResponse {
		if ($this->userId === null) {
			return new DataResponse([], Http::STATUS_UNAUTHORIZED);
		}

		if ($enabled) {
			$this->hintService->reset($this->userId);
		} else {
			$this->hintService->disable($this->userId);
		}
		return new DataResponse([]);
	}
}
