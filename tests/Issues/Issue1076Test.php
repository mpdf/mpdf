<?php

namespace Issues;

class Issue1076Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testIndexPageNumbersIncludePagesInsertedByToc()
	{
		$this->assertSame(['Page 2 2', 'Page 3 3'], $this->getIndexEntries('<tocpagebreak links="1" />'));
	}

	public function testIndexPageNumbersWithTocResettingPageNumbers()
	{
		$this->assertSame(['Page 2 1', 'Page 3 2'], $this->getIndexEntries('<tocpagebreak links="1" resetpagenum="1" />'));
	}

	public function testIndexPageNumbersWithTocUsingPageNumberStyle()
	{
		$this->assertSame(['Page 2 i', 'Page 3 ii'], $this->getIndexEntries('<tocpagebreak links="1" resetpagenum="1" pagenumstyle="i" />'));
	}

	private function getIndexEntries($tocTag)
	{
		$mpdf = new \Mpdf\Mpdf();

		$mpdf->WriteHTML($tocTag . '

			<h1>Page 2</h1>
			<tocentry content="Page 2" level="1" />
			<indexentry content="Page 2" />

			<pagebreak />

			<h1>Page 3</h1>
			<tocentry content="Page 3" level="1" />
			<indexentry content="Page 3" />

			<pagebreak />

			<indexinsert links="on" />
		');

		$text = $this->getPageText($mpdf->pages[$mpdf->page]);

		preg_match_all('/Page (\d) (\d|i+)/', $text, $matches, PREG_SET_ORDER);

		return array_column($matches, 0);
	}

	private function getPageText($content)
	{
		preg_match_all('/\((.*?)\) Tj/s', $content, $matches);

		$text = mb_convert_encoding(implode('', $matches[1]), 'UTF-8', 'UTF-16BE');

		return preg_replace('/\s+/u', ' ', str_replace("\xc2\xa0", ' ', $text));
	}

}
