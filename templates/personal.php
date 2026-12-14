<?php
/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/** @var \OCP\IL10N $l */
?>
<section id="nmc-onboarding-settings" class="section" aria-labelledby="nmc-onboarding-settings-title">
	<h2 id="nmc-onboarding-settings-title"><?php p($l->t('Hints & tips')); ?></h2>
	<p class="settings-hint"><?php p($l->t('Tips explain the main features of MagentaCLOUD when you use them for the first time. Show them again to see all tips once more.')); ?></p>
	<button type="button" id="nmc-onboarding-show-tips" class="button"><?php p($l->t('Show tips again')); ?></button>
	<p id="nmc-onboarding-status" class="nmc-onboarding-settings__status" role="status"></p>
	<p id="nmc-onboarding-error" class="nmc-onboarding-settings__error" role="alert"></p>
</section>
