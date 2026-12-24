<?php

namespace Issues;

class Issue2116Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private $html = '
		<h1>Contents</h1>
		<tocpagebreak links="on">
		<tocpagebreak name="Figures" links="on">
		<tocpagebreak name="Maps" links="on">
		<h1>Chapter</h1>
		<figure><p>Image</p><figcaption>Figure <b>one</b> &amp; more</figcaption></figure>
		<pagebreak>
		<figure><p>Image</p><figcaption toc-name="Maps">Map one</figcaption></figure>
		<figure><p>Image</p><figcaption>Figure two</figcaption></figure>
		<figure><p>Image</p><figcaption></figcaption></figure>
	';

	public function testCaptionsAreCollectedIntoNamedTablesOfContents()
	{
		$entries = $this->getEntries(['H1' => 0, 'FIGCAPTION' => ['level' => 0, 'name' => 'Figures']]);

		$this->assertSame(['Contents', 'Chapter'], $entries['default']);
		$this->assertSame(['Figure one &amp; more', 'Figure two'], $entries['figures']);
		$this->assertSame(['Map one'], $entries['maps']);
	}

	public function testCaptionsWithoutNameUseDefaultTableOfContents()
	{
		$entries = $this->getEntries(['FIGCAPTION' => 0]);

		$this->assertSame(['Figure one &amp; more', 'Figure two'], $entries['default']);
		$this->assertSame(['Map one'], $entries['maps']);
	}

	public function testCaptionsAreNotCollectedByDefault()
	{
		$entries = $this->getEntries(['H1' => 0]);

		$this->assertSame(['default' => ['Contents', 'Chapter']], $entries);
	}

	private function getEntries(array $h2toc)
	{
		$mpdf = new \Mpdf\Mpdf(['h2toc' => $h2toc]);
		$mpdf->WriteHTML($this->html);

		$property = new \ReflectionProperty(\Mpdf\Mpdf::class, 'tableOfContents');
		if (\PHP_VERSION_ID < 80100) {
			$property->setAccessible(true);
		}
		$toc = $property->getValue($mpdf);

		$entries = [];
		foreach ($toc->_toc as $entry) {
			$entries[$entry['toc_id'] ?: 'default'][] = trim($entry['t']);
		}

		$mpdf->OutputBinaryData();

		return $entries;
	}

}
