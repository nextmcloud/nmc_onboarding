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

const page = loadState('nmc_onboarding', 'page', 'files')
const pendingHints = new Set(loadState('nmc_onboarding', 'pendingHints', [])
	.filter((hintId) => HINTS[hintId]?.page === page))
const minViewportWidth = loadState('nmc_onboarding', 'minViewportWidth', 768)
const wideViewport = window.matchMedia(`(min-width: ${minViewportWidth}px)`)

const triggeredHints = new Set()
const shownHints = new Set()

const state = Vue.observable({
	hintId: null,
	anchor: null,
})

const isRendered = (element) => !!element && element.getClientRects().length > 0

// A modal hides every hint except one anchored inside that modal.
const isBlockedByModal = (anchor) => [...document.querySelectorAll('.modal-mask, [role="dialog"][aria-modal="true"]')]
	.some((modal) => isRendered(modal) && !modal.contains(anchor))

const candidates = () => [...pendingHints]
	.filter((hintId) => HINTS[hintId].trigger === 'auto' || triggeredHints.has(hintId))
	.sort((a, b) => HINTS[a].priority - HINTS[b].priority)

const dismiss = async (hintId) => {
	if (!pendingHints.delete(hintId)) {
		return
	}
	triggeredHints.delete(hintId)
	if (state.hintId === hintId) {
		state.hintId = null
		state.anchor = null
	}
	scheduleUpdate()

	try {
		await axios.post(generateUrl(`/apps/nmc_onboarding/hints/${hintId}/seen`))
	} catch (error) {
		console.error('[nmc_onboarding] Failed to store dismissed hint', hintId, error)
	}
}

const update = () => {
	const current = state.hintId
	if (current && shownHints.has(current) && HINTS[current].dismissWhenAnchorGone && !isRendered(HINTS[current].findAnchor())) {
		dismiss(current)
		return
	}

	let next = null
	let anchor = null
	if (wideViewport.matches) {
		for (const hintId of candidates()) {
			const candidateAnchor = HINTS[hintId].findAnchor()
			if (isRendered(candidateAnchor) && !isBlockedByModal(candidateAnchor)) {
				next = hintId
				anchor = candidateAnchor
				break
			}
		}
	}

	state.hintId = next
	state.anchor = anchor
	if (next) {
		shownHints.add(next)
	}
}

let frame = null
function scheduleUpdate() {
	if (frame !== null) {
		return
	}
	frame = requestAnimationFrame(() => {
		frame = null
		update()
	})
}

const trigger = (hintId) => {
	if (pendingHints.has(hintId)) {
		triggeredHints.add(hintId)
		scheduleUpdate()
	}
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

const subscribeFilesTriggers = () => {
	if (pendingHints.has('share_button')) {
		onItemAdded(() => {
			// Adding content means the Add hint has served its purpose.
			dismiss('add_button')
			trigger('share_button')
		})
	}
	if (pendingHints.has('navigation')) {
		subscribe('files_sharing:share:created', () => trigger('navigation'))
		subscribe('files:favorites:added', () => trigger('navigation'))
	}
}

const mountBubble = () => {
	const el = document.createElement('div')
	document.body.appendChild(el)

	new Vue({
		render: (h) => {
			const hint = HINTS[state.hintId]
			return hint && state.anchor
				? h(OnboardingBubble, {
					key: state.hintId,
					props: {
						hintId: state.hintId,
						anchor: state.anchor,
						placement: hint.placement,
						distance: hint.offset,
						arrowInset: hint.arrowInset,
						variant: hint.variant,
						title: hint.title(),
						text: hint.text(),
					},
					on: { close: () => dismiss(state.hintId) },
				})
				: null
		},
	}).$mount(el)
}

const init = () => {
	mountBubble()

	new MutationObserver(scheduleUpdate).observe(document.body, { childList: true, subtree: true })
	wideViewport.addEventListener('change', scheduleUpdate)

	// Using the highlighted control counts as having seen its hint.
	document.addEventListener('click', (event) => {
		const hintId = state.hintId
		if (hintId && HINTS[hintId].dismissOnAnchorClick !== false && state.anchor?.contains(event.target)) {
			dismiss(hintId)
		}
	}, true)

	if (page === 'files') {
		subscribeFilesTriggers()
	}
	scheduleUpdate()
}

if (pendingHints.size > 0) {
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init)
	} else {
		init()
	}
}
