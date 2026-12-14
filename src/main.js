/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import Vue from 'vue'
import axios from '@nextcloud/axios'
import { subscribe } from '@nextcloud/event-bus'
import { loadState } from '@nextcloud/initial-state'
import { translate } from '@nextcloud/l10n'
import { generateUrl } from '@nextcloud/router'

import OnboardingBubble from './components/OnboardingBubble.vue'
import { HINTS } from './hints.js'

Vue.prototype.t = translate

// Status.FINISHED of @nextcloud/upload
const UPLOAD_FINISHED = 3

const pendingHints = new Set(loadState('nmc_onboarding', 'pendingHints', []))
const minViewportWidth = loadState('nmc_onboarding', 'minViewportWidth', 768)
const wideViewport = window.matchMedia(`(min-width: ${minViewportWidth}px)`)

const state = Vue.observable({
	hintId: null,
	anchor: null,
	blocked: true,
})

const isModalOpen = () => [...document.querySelectorAll('.modal-mask, [role="dialog"][aria-modal="true"]')]
	.some((element) => element.getClientRects().length > 0)

const update = () => {
	state.blocked = !wideViewport.matches || isModalOpen()
	state.anchor = state.hintId ? HINTS[state.hintId].findAnchor() : null
}

let frame = null
const scheduleUpdate = () => {
	if (frame !== null) {
		return
	}
	frame = requestAnimationFrame(() => {
		frame = null
		update()
	})
}

const isVisible = () => state.hintId !== null && state.anchor !== null && !state.blocked

const dismiss = async () => {
	const hintId = state.hintId
	state.hintId = null
	state.anchor = null
	pendingHints.delete(hintId)

	try {
		await axios.post(generateUrl(`/apps/nmc_onboarding/hints/${hintId}/seen`))
	} catch (error) {
		console.error('[nmc_onboarding] Failed to store dismissed hint', hintId, error)
	}
}

// Only one bubble at a time: a newly triggered hint replaces (and completes) the current one.
const activate = (hintId) => {
	if (!pendingHints.has(hintId) || state.hintId === hintId) {
		return
	}
	if (state.hintId !== null) {
		dismiss()
	}
	state.hintId = hintId
	scheduleUpdate()
}

// The Files app creates the shared uploader lazily, so poll for it briefly.
const waitForUploader = (attemptsLeft = 60) => new Promise((resolve, reject) => {
	if (window._nc_uploader) {
		resolve(window._nc_uploader)
	} else if (attemptsLeft === 0) {
		reject(new Error('Uploader not available'))
	} else {
		setTimeout(() => waitForUploader(attemptsLeft - 1).then(resolve, reject), 500)
	}
})

const onItemAdded = (callback) => {
	subscribe('files:node:created', callback)
	waitForUploader()
		.then((uploader) => uploader.addNotifier((upload) => {
			if (upload.status === UPLOAD_FINISHED) {
				callback()
			}
		}))
		.catch((error) => console.error('[nmc_onboarding]', error))
}

const mountBubble = () => {
	const el = document.createElement('div')
	document.body.appendChild(el)

	new Vue({
		render: (h) => isVisible()
			? h(OnboardingBubble, {
				key: state.hintId,
				props: {
					hintId: state.hintId,
					anchor: state.anchor,
					placement: HINTS[state.hintId].placement,
					distance: HINTS[state.hintId].distance,
					title: HINTS[state.hintId].title(),
					text: HINTS[state.hintId].text(),
				},
				on: { close: dismiss },
			})
			: null,
	}).$mount(el)
}

const init = () => {
	mountBubble()

	new MutationObserver(scheduleUpdate).observe(document.body, { childList: true, subtree: true })
	wideViewport.addEventListener('change', scheduleUpdate)

	// Using the highlighted control counts as having seen its hint.
	document.addEventListener('click', (event) => {
		if (isVisible() && state.anchor.contains(event.target)) {
			dismiss()
		}
	}, true)

	if (pendingHints.has('share_button')) {
		onItemAdded(() => activate('share_button'))
	}
	activate('add_button')
}

if (pendingHints.size > 0) {
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init)
	} else {
		init()
	}
}
