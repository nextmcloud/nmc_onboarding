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

class Reset extends Command {

	public function __construct(
		private HintService $hintService,
		private IUserManager $userManager,
	) {
		parent::__construct();
	}

	protected function configure(): void {
		$this
			->setName('nmc_onboarding:reset')
			->setDescription('Show all onboarding hints to a user again')
			->addArgument('uid', InputArgument::REQUIRED, 'User ID');
	}

	protected function execute(InputInterface $input, OutputInterface $output): int {
		$uid = $input->getArgument('uid');
		if (!$this->userManager->userExists($uid)) {
			$output->writeln('<error>User ' . $uid . ' does not exist</error>');
			return self::FAILURE;
		}

		$this->hintService->reset($uid);
		$output->writeln('Onboarding hints reset for ' . $uid);
		return self::SUCCESS;
	}
}
