<?php

namespace Mpdf;

class ObjectInjectionTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	const MARKER_TEXT = "\xc2\xbb\xc2\xa4\xc2\xac";

	const PAYLOAD = 'type=image,objattr=O:26:"Mpdf\ObjectInjectionCanary":0:{}';

	protected function set_up()
	{
		parent::set_up();

		ObjectInjectionCanary::$woken = false;
	}

	/**
	 * @dataProvider dataProviderForgedMarker
	 */
	public function testForgedMarkerInContentIsNotUnserialized($config, $html)
	{
		$mpdf = new Mpdf($config);

		try {
			$mpdf->WriteHTML($html);
			$mpdf->Output('', 'S');
		} catch (\Exception $e) {
		} catch (\Throwable $e) {
		}

		$this->assertFalse(ObjectInjectionCanary::$woken);
		$this->assertFalse(isset($e), isset($e) ? $e->getMessage() : '');
	}

	public function dataProviderForgedMarker()
	{
		$text = htmlspecialchars(self::MARKER_TEXT . self::PAYLOAD . self::MARKER_TEXT);
		$entities = '&#187;&#164;&#172;' . self::PAYLOAD . '&#187;&#164;&#172;';
		$bytes = implode('|', array_map('ord', str_split(Mpdf::OBJECT_IDENTIFIER . self::PAYLOAD . Mpdf::OBJECT_IDENTIFIER)));
		$nested = htmlspecialchars("\xc2\xbb\xc2\xa4" . self::MARKER_TEXT . "\xc2\xac" . self::PAYLOAD);

		return [
			'core fonts, paragraph' => [['mode' => 'c'], '<p>' . $text . '</p>'],
			'core fonts, table cell' => [['mode' => 'c'], '<table><tr><td>Name</td><td> ' . $text . '</td></tr></table>'],
			'core fonts, nested marker' => [['mode' => 'c'], '<p>' . $nested . '</p>'],
			'core fonts, entities' => [['mode' => 'c'], '<p>' . $entities . '</p>'],
			'core default font' => [['default_font' => 'chelvetica'], '<p>' . $text . '</p>'],
			'font face' => [[], '<p><font face="chelvetica">' . $entities . '</font></p>'],
			'font shorthand' => [[], '<p><span style="font: 12px chelvetica">' . $entities . '</span></p>'],
			'tta' => [[], '<div><tta>' . $bytes . '</tta></div>'],
			'tts' => [[], '<tts>' . $bytes . '</tts>'],
			'ttz in table' => [[], '<table><tr><td><ttz>' . $bytes . '</ttz></td></tr></table>'],
		];
	}

	public function testObjAttrIsUnserializedWithoutClasses()
	{
		if (PHP_VERSION_ID < 70000) {
			$this->markTestSkipped('unserialize() options are not available');
		}

		$mpdf = new Mpdf();
		$objattr = $mpdf->_getObjAttr(Mpdf::OBJECT_IDENTIFIER . self::PAYLOAD . Mpdf::OBJECT_IDENTIFIER);

		$this->assertFalse(ObjectInjectionCanary::$woken);
		$this->assertSame([], $objattr);
	}

	public function testGenuineObjectsStillRender()
	{
		$mpdf = new Mpdf(['mode' => 'c']);
		$mpdf->WriteHTML('<p>A <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" width="10" /> <input type="text" value="x" /><textarea>t</textarea></p><hr /><table><tr><td><table><tr><td>n</td></tr></table></td></tr></table>');

		$this->assertStringStartsWith('%PDF', $mpdf->Output('', 'S'));
	}

}
