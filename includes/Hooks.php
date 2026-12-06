<?php

namespace MediaWiki\Extension\PrettyURLs;

use MediaWiki\Config\Config;
use MediaWiki\Hook\GetLocalURLHook;
use MediaWiki\MainConfigNames;

class Hooks implements GetLocalURLHook {
	public function __construct( private readonly Config $config ) {
	}

	/** @inheritDoc */
	public function onGetLocalURL( $title, &$url, $query ): void {
		$dbkey = wfUrlencode( $title->getPrefixedDBkey() );
		$script = $this->config->get( MainConfigNames::Script );
		if ( $url === "$script?title=$dbkey&$query" ) {
			$articlePath = $this->config->get( MainConfigNames::ArticlePath );
			$url = wfAppendQuery( str_replace( '$1', $dbkey, $articlePath ), $query );
		}
	}
}
