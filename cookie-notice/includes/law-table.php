<?php
// exit if accessed directly
if ( ! defined( 'ABSPATH' ) )
	exit;

/**
 * The banner's law table, as the plugin reads it.
 *
 * GENERATED FILE — DO NOT EDIT. Written by tests/scripts/sync-geo-defaults.mjs from
 * tests/unit/fixtures/geo-defaults.json, the copy of the banner's published law table
 * (web-channel-v2_4 geo-defaults.json). To change a value, change the banner's table,
 * then run: npm run geo:sync -- --from <path|url>
 *
 * Cookie_Notice::OPT_IN_LAWS / OPT_OUT_LAWS are aliases of these lists. The law save
 * (Welcome_API, cn_laws) writes CREATE for each newly ticked law.
 */
class Cookie_Notice_Law_Table {

	/** Version of the banner's law table this file was written from. */
	const SOURCE_VERSION = 3;

	/** The laws a site can tick, in the table's order. */
	const LAWS = [ 'gdpr', 'ccpa', 'otherus', 'ukpecr', 'lgpd', 'pipeda', 'popia' ];

	/** Opt-in regime: explicit prior consent. */
	const OPT_IN_LAWS = [ 'gdpr', 'ukpecr', 'lgpd' ];

	/** Opt-out regime: processing allowed until the visitor declines. */
	const OPT_OUT_LAWS = [ 'ccpa', 'otherus', 'pipeda', 'popia' ];

	/** Laws whose save turns off consent by scroll, click and close (not the opt-in regime). */
	const NO_IMPLIED_CONSENT_LAWS = [ 'gdpr', 'ukpecr', 'lgpd', 'popia' ];

	/** Laws whose save turns the Do Not Sell link on. */
	const DONT_SELL_LAWS = [ 'ccpa', 'otherus' ];

	/**
	 * Designer config values a newly ticked law writes: 'always', and 'whenGpcAllowed'
	 * only where the site may use GPC.
	 */
	const CREATE = [
		'gdpr' => [
			'always' => [
				'onClose' => false,
				'onClick' => false,
				'onScroll' => false,
				'uiBlocking' => false,
				'privacyPolicyLink' => true,
				'revokeConsent' => true,
			],
			'whenGpcAllowed' => [],
		],
		'ccpa' => [
			'always' => [
				'dontSellLink' => true,
				'privacyPolicyLink' => true,
			],
			'whenGpcAllowed' => [
				'gpcSupportMode' => true,
				'gpcBannerMode' => 'passive',
			],
		],
		'otherus' => [
			'always' => [
				'dontSellLink' => true,
				'privacyPolicyLink' => true,
			],
			'whenGpcAllowed' => [
				'gpcSupportMode' => true,
				'gpcBannerMode' => 'passive',
			],
		],
		'ukpecr' => [
			'always' => [
				'revokeConsent' => true,
				'onClose' => false,
				'onClick' => false,
				'onScroll' => false,
				'privacyPolicyLink' => true,
			],
			'whenGpcAllowed' => [],
		],
		'lgpd' => [
			'always' => [
				'onClose' => false,
				'onClick' => false,
				'onScroll' => false,
				'privacyPolicyLink' => true,
				'revokeConsent' => true,
			],
			'whenGpcAllowed' => [],
		],
		'pipeda' => [
			'always' => [
				'privacyPolicyLink' => true,
				'revokeConsent' => true,
			],
			'whenGpcAllowed' => [],
		],
		'popia' => [
			'always' => [
				'revokeConsent' => true,
				'onClose' => false,
				'onClick' => false,
				'onScroll' => false,
				'privacyPolicyLink' => true,
			],
			'whenGpcAllowed' => [],
		],
	];
}
