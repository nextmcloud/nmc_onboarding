<template>
	<div class="nmc-onboarding-bubble"
		role="dialog"
		:aria-labelledby="titleId"
		:aria-describedby="textId"
		:data-side="side"
		:data-variant="variant"
		:style="bubbleStyle">
		<div class="nmc-onboarding-bubble__header">
			<h2 :id="titleId" class="nmc-onboarding-bubble__title">
				{{ title }}
			</h2>
			<button type="button"
				class="nmc-onboarding-bubble__close"
				:aria-label="t('nmc_onboarding', 'Close hint')"
				@click="$emit('close')">
				<svg viewBox="0 0 24 24"
					width="24"
					height="24"
					aria-hidden="true"
					focusable="false">
					<path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
				</svg>
			</button>
		</div>
		<p :id="textId" class="nmc-onboarding-bubble__text">
			{{ text }}
		</p>
		<div ref="arrow" class="nmc-onboarding-bubble__arrow" :style="arrowStyle" />
	</div>
</template>

<script>
import { arrow, autoUpdate, computePosition, flip, hide, offset, shift } from '@floating-ui/dom'

const OPPOSITE_SIDE = {
	top: 'bottom',
	right: 'left',
	bottom: 'top',
	left: 'right',
}

export default {
	name: 'OnboardingBubble',
	props: {
		hintId: {
			type: String,
			required: true,
		},
		anchor: {
			type: HTMLElement,
			required: true,
		},
		placement: {
			type: String,
			default: 'bottom',
		},
		/** Anything floating-ui's offset() accepts. */
		distance: {
			type: [Number, Object, Function],
			default: 16,
		},
		/** Pins the arrow this far from the bubble's start edge. */
		arrowInset: {
			type: Number,
			default: null,
		},
		variant: {
			type: String,
			default: 'green',
			validator: (value) => ['green', 'lime', 'mint'].includes(value),
		},
		title: {
			type: String,
			required: true,
		},
		text: {
			type: String,
			required: true,
		},
	},
	emits: ['close'],
	data() {
		return {
			position: null,
		}
	},
	computed: {
		titleId() {
			return `nmc-onboarding-${this.hintId}-title`
		},
		textId() {
			return `nmc-onboarding-${this.hintId}-text`
		},
		side() {
			return (this.position?.placement ?? this.placement).split('-')[0]
		},
		bubbleStyle() {
			if (!this.position) {
				return { visibility: 'hidden' }
			}
			return {
				left: `${this.position.x}px`,
				top: `${this.position.y}px`,
				visibility: this.position.referenceHidden ? 'hidden' : 'visible',
			}
		},
		arrowStyle() {
			if (!this.position) {
				return {}
			}
			const { arrowX, arrowY } = this.position
			const isVertical = this.side === 'top' || this.side === 'bottom'
			const inset = this.arrowInset != null ? `${this.arrowInset}px` : null
			return {
				left: isVertical && inset ? inset : (arrowX != null ? `${arrowX}px` : ''),
				top: !isVertical && inset ? inset : (arrowY != null ? `${arrowY}px` : ''),
				[OPPOSITE_SIDE[this.side]]: 'calc(var(--nmc-onboarding-arrow-size) / -2)',
			}
		},
	},
	watch: {
		anchor() {
			this.startPositioning()
		},
	},
	mounted() {
		// Inside a modal the bubble must live in its focus trap to stay keyboard reachable.
		// Vue inserts a new bubble where the previous one was, so always re-home it.
		const container = this.anchor.closest('.modal-mask') ?? document.body
		container.appendChild(this.$el)
		this.startPositioning()
		document.addEventListener('keydown', this.onKeydown)
	},
	beforeDestroy() {
		this.stopPositioning?.()
		document.removeEventListener('keydown', this.onKeydown)
	},
	methods: {
		startPositioning() {
			this.stopPositioning?.()
			this.stopPositioning = autoUpdate(this.anchor, this.$el, this.updatePosition)
		},
		async updatePosition() {
			const { x, y, placement, middlewareData } = await computePosition(this.anchor, this.$el, {
				placement: this.placement,
				strategy: 'fixed',
				middleware: [
					offset(this.distance),
					flip(),
					shift({ padding: 16 }),
					arrow({ element: this.$refs.arrow, padding: 16 }),
					hide(),
				],
			})
			this.position = {
				x,
				y,
				placement,
				arrowX: middlewareData.arrow?.x,
				arrowY: middlewareData.arrow?.y,
				referenceHidden: middlewareData.hide?.referenceHidden,
			}
		},
		onKeydown(event) {
			if (event.key === 'Escape') {
				this.$emit('close')
			}
		},
	},
}
</script>

<style lang="scss" scoped>
.nmc-onboarding-bubble {
	// No ODS tokens match the design's greens; keep them in one place.
	--nmc-onboarding-bubble-background: #90df8b;
	--nmc-onboarding-bubble-text: #000;
	--nmc-onboarding-arrow-size: 8px;

	position: fixed;
	top: 0;
	left: 0;
	z-index: 1500;
	box-sizing: border-box;
	width: 336px;
	max-width: calc(100vw - 32px);
	padding: 16px;
	border-radius: var(--radius-extra-small, 6px);
	background-color: var(--nmc-onboarding-bubble-background);
	color: var(--nmc-onboarding-bubble-text);
	overflow-wrap: break-word;

	&__header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 8px;
		margin-bottom: 8px;
	}

	&__title {
		margin: 0;
		font-size: 16px;
		font-weight: 700;
		line-height: 22px;
		color: inherit;
	}

	// Nested to outrank core's button:not(...):not(...) margin rule.
	.nmc-onboarding-bubble__close {
		display: inline-flex;
		flex-shrink: 0;
		align-items: center;
		justify-content: center;
		width: 32px;
		height: 32px;
		min-height: 32px;
		margin: -4px -6px -4px 0;
		padding: 0;
		border: none;
		border-radius: 50%;
		background: transparent;
		color: inherit;
		cursor: pointer;

		svg {
			fill: currentColor;
		}

		&:hover {
			background-color: rgba(0, 0, 0, 0.08);
		}

		&:focus-visible {
			outline: 2px solid currentColor;
			outline-offset: -2px;
		}
	}

	&__text {
		margin: 0;
		font-size: 14px;
		line-height: 20px;
		color: inherit;
	}

	&[data-variant='lime'] {
		--nmc-onboarding-bubble-background: #b2dd6c;
	}

	&[data-variant='mint'] {
		--nmc-onboarding-bubble-background: #7addb2;
	}

	&__arrow {
		position: absolute;
		width: var(--nmc-onboarding-arrow-size);
		height: var(--nmc-onboarding-arrow-size);
		background-color: var(--nmc-onboarding-bubble-background);
		transform: rotate(45deg);
		pointer-events: none;
	}
}
</style>
