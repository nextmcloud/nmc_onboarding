<?php
/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

/** @var \OCP\IL10N $l */
/** @var array{showTips: bool} $_ */
?>
<section id="nmc-onboarding-settings" class="section" aria-labelledby="nmc-onboarding-settings-title">
	<h2 id="nmc-onboarding-settings-title"><?php p($l->t('Show hints & tips')); ?></h2>
	<p id="nmc-onboarding-settings-description" class="settings-hint"><?php p($l->t('Enable this option to see all tips and hints once more. They will appear again when you use the respective feature.')); ?></p>
	<input type="checkbox"
		id="nmc-onboarding-show-tips"
		class="checkbox"
		aria-describedby="nmc-onboarding-settings-description"
		<?php if ($_['showTips']) { ?>checked<?php } ?>>
	<label for="nmc-onboarding-show-tips"><?php p($l->t('Show tips & hints')); ?></label>
	<p id="nmc-onboarding-status" class="nmc-onboarding-settings__status" role="status"></p>
	<p id="nmc-onboarding-error" class="nmc-onboarding-settings__error" role="alert"></p>
</section>
