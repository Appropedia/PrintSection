<?php

use MediaWiki\MediaWikiServices;

class PrintSection {

    public static function onSkinEditSectionLinks( $skin, $title, $section, $tooltip, &$links, $lang ) {
        $out = $skin->getOutput();
        $out->addModules( 'ext.printsection' );
    }
}
