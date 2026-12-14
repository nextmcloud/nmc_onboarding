/**
 * SPDX-FileCopyrightText: 2026 T-Systems International
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import { createAppConfig } from '@nextcloud/vite-config'
import { join } from 'node:path'

export default createAppConfig({
	main: join(__dirname, 'src', 'main.js'),
	settings: join(__dirname, 'src', 'settings.js'),
}, {
	thirdPartyLicense: false,
	config: {
		build: {
			cssCodeSplit: false,
		},
	},
})
