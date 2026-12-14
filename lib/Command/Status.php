<?php

declare(strict_types=1);

/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\NMC_Onboarding\Command;

use OCA\NMC_Onboarding\Service\HintService;
use OCP\IUserManager;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class Status extends Command {

	public function __construct(
		private HintService $hintService,
		private IUserManager $userManager,
	) {
		parent::__construct();
	}

	protected function configure(): void {
		$this
			->setName('nmc_onboarding:status')
			->setDescription('Show the onboarding hint state of a user')
			->addArgument('uid', InputArgument::REQUIRED, 'User ID');
	}

	protected function execute(InputInterface $input, OutputInterface $output): int {
		$user = $this->userManager->get($input->getArgument('uid'));
		if ($user === null) {
			$output->writeln('<error>User ' . $input->getArgument('uid') . ' does not exist</error>');
			return self::FAILURE;
		}

		$firstLogin = $user->getFirstLogin();
		$cutoff = $this->hintService->getCutoff();
		$stored = $this->hintService->getStoredEnabled($user->getUID());
		$byCutoff = $this->hintService->isNewByCutoff($user);

		$rows = [
			'First login' => $firstLogin > 0 ? date('c', $firstLogin) : 'unknown',
			'Cutoff' => $cutoff > 0 ? date('c', $cutoff) : 'not set',
			'Enabled' => match (true) {
				$stored !== null => $stored ? 'yes' : 'no',
				$byCutoff !== null => 'not stored yet, cutoff makes it ' . ($byCutoff ? 'yes' : 'no'),
				default => 'no (not stored, no cutoff)',
			},
		];
		foreach (HintService::HINTS as $hint) {
			$rows[$hint] = $this->hintService->isSeen($user->getUID(), $hint) ? 'seen' : 'not seen';
		}
		foreach ($rows as $label => $value) {
			$output->writeln(sprintf('%-14s %s', $label . ':', $value));
		}
		return self::SUCCESS;
	}
}
