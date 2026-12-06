<?php

namespace MediaWiki\Extension\PrettyURLs\Tests;

use MediaWiki\MainConfigNames;
use MediaWiki\Title\Title;
use MediaWikiIntegrationTestCase;

/**
 * @group PrettyURLs
 * @group Database
 * @covers \MediaWiki\Extension\PrettyURLs\Hooks
 */
class HooksTest extends MediaWikiIntegrationTestCase {
	public function testRewritesScriptUrlWithQueryArguments(): void {
		$this->overrideConfigValue( MainConfigNames::LanguageCode, 'zh' );
		$this->overrideConfigValue( MainConfigNames::ArticlePath, '/w/$1' );
		$this->overrideConfigValue( MainConfigNames::VariantArticlePath, '/$2/$1' );
		$this->overrideConfigValue( MainConfigNames::ActionPaths, [
			'edit' => '/e/$1',
		] );
		$this->overrideConfigValue( MainConfigNames::Script, '/index.php' );
		$this->overrideConfigValue( MainConfigNames::MainPageIsDomainRoot, true );
		$this->overrideConfigValue( MainConfigNames::UseDatabaseMessages, true );
		$this->assertStatusGood( $this->editPage( 'MediaWiki:Mainpage', 'Main Page' ) );

		$title = Title::newFromText( 'Example page' );
		$this->assertSame(
			'/e/Example_page',
			$title->getEditURL()
		);
		$this->assertSame(
			'/e/Example_page?oldid=123',
			$title->getLocalURL( 'action=edit&oldid=123' )
		);
		$this->assertSame(
			'/w/Example_page?diff=123&oldid=prev',
			$title->getLocalURL( 'diff=123&oldid=prev' )
		);
		$this->assertSame(
			'/zh/Example_page',
			$title->getLocalURL( 'variant=zh' )
		);
		// TODO: Change to /zh/Example_page?oldid=123
		$this->assertSame(
			'/w/Example_page?variant=zh&oldid=123',
			$title->getLocalURL( 'variant=zh&oldid=123' )
		);

		$mainPage = Title::newMainPage();
		// TODO: Change to /e/
		$this->assertSame(
			'/e/Main_Page',
			$mainPage->getEditURL()
		);
		// TODO: Change to /e/?oldid=123
		$this->assertSame(
			'/e/Main_Page?oldid=123',
			$mainPage->getLocalURL( 'action=edit&oldid=123' )
		);
		// TODO: Change to /?diff=123&oldid=prev
		$this->assertSame(
			'/w/Main_Page?diff=123&oldid=prev',
			$mainPage->getLocalURL( 'diff=123&oldid=prev' )
		);
		// TODO: Change to /zh/
		$this->assertSame(
			'/zh/Main_Page',
			$mainPage->getLocalURL( 'variant=zh' )
		);
		// TODO: Change to /zh/?oldid=123
		$this->assertSame(
			'/w/Main_Page?variant=zh&oldid=123',
			$mainPage->getLocalURL( 'variant=zh&oldid=123' )
		);
	}
}
