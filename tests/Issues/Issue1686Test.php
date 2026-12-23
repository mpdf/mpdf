<?php

namespace Issues;

class Issue1686Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * Adobe Illustrator declares its namespace URIs as entities in the DOCTYPE
	 */
	public function testSvgWithDoctypeEntities()
	{
		$svg = '<?xml version="1.0" encoding="utf-8"?>
<!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd" [
	<!ENTITY ns_extend "http://ns.adobe.com/Extensibility/1.0/">
	<!ENTITY ns_ai "http://ns.adobe.com/AdobeIllustrator/10.0/">
]>
<svg version="1.1" xmlns:x="&ns_extend;" xmlns:i="&ns_ai;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 302 71">
	<rect x="0" y="0" width="100" height="50" fill="#ff0000"/>
</svg>';

		$this->mpdf->WriteHTML('<img src="data:image/svg+xml;base64,' . base64_encode($svg) . '">');

		$this->assertCount(1, $this->mpdf->formobjects);
		$image = reset($this->mpdf->formobjects);
		$this->assertNotEmpty($image['data']);
	}

}
