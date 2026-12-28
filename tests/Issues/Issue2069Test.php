<?php

namespace Issues;

use Mpdf\HTMLParserMode;

class Issue2069Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider classNames
	 */
	public function testStylesheetOrderDeterminesTextAndBackgroundColors($classes)
	{
		$this->mpdf->SetCompression(false);
		$this->mpdf->WriteHTML('<style>
			.text-b { background-color: black; text-transform: uppercase; color: green; }
			.text-a, .text-c { background-color: blue; color: red; text-decoration: line-through; }
		</style><div class="' . $classes . '">Foo</div>');

		$pdf = $this->mpdf->OutputBinaryData();
		$this->assertStringContainsString('1.000 0.000 0.000 rg', $pdf);
		$this->assertStringContainsString('0.000 0.000 1.000 rg', $pdf);
		$this->assertStringContainsString('(FOO)', $pdf);
	}

	public static function classNames()
	{
		return [['text-b text-a'], ['text-a text-b'], ['text-b text-c'], ['text-c text-b']];
	}

	public function testRepeatedSelectorsOnlyOverridePropertiesTheyDeclare()
	{
		$this->mpdf->WriteHTML('
			.a { color: black; background-color: green; text-decoration: line-through; }
			.b { color: green; background-color: blue; padding: 2px; }
			.a { color: red; }
		', HTMLParserMode::HEADER_CSS);
		$this->mpdf->WriteHTML('.a { padding-top: 3px; }', HTMLParserMode::HEADER_CSS);

		$style = $this->getCssManager()->mergeCss('INLINE', 'SPAN', ['CLASS' => 'B A A']);
		$this->assertSame('red', $style['COLOR']);
		$this->assertSame('blue', $style['BACKGROUND-COLOR']);
		$this->assertSame('line-through', $style['TEXT-DECORATION']);
		$this->assertSame('3px', $style['PADDING-TOP']);
		$this->assertSame('2px', $style['PADDING-LEFT']);
	}

	public function testSourceOrderBreaksTiesWithinEachSelectorGroup()
	{
		$css = $this->getCssManager();
		$css->readCss('<style>
			#special { color: purple; }
			.z.b { color: green; }
			.z.a { color: red; }
			div.b { background-color: black; border: 1px solid red; }
			div.a { background-color: blue; border-top-color: blue; }
			.b { color: orange; background-color: yellow; }
		</style>');

		$attr = ['CLASS' => 'Z B A'];
		$style = $css->previewBlockCss('DIV', $attr);
		$this->assertSame('red', $style['COLOR']);
		$this->assertSame('blue', $style['BACKGROUND-COLOR']);
		$this->assertSame('1px solid blue', $style['BORDER-TOP']);
		$this->assertSame('1px solid red', $style['BORDER-LEFT']);

		$attr['ID'] = 'SPECIAL';
		$this->assertSame('purple', $css->previewBlockCss('DIV', $attr)['COLOR']);
		$attr['STYLE'] = 'color: brown';
		$this->assertSame('brown', $css->previewBlockCss('DIV', $attr)['COLOR']);
	}

	private function getCssManager()
	{
		$property = new \ReflectionProperty($this->mpdf, 'cssManager');
		if (\PHP_VERSION_ID < 80100) {
			$property->setAccessible(true);
		}
		return $property->getValue($this->mpdf);
	}

}
