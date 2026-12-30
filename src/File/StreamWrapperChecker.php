<?php

namespace Mpdf\File;

use Mpdf\Mpdf;

final class StreamWrapperChecker
{

	private $mpdf;

	public function __construct(Mpdf $mpdf)
	{
		$this->mpdf = $mpdf;
	}

	/**
	 * @param string $filename
	 * @return bool
	 * @since 7.1.8
	 */
	public function hasBlacklistedStreamWrapper($filename)
	{
		$filename = str_replace('\\', '/', (string) $filename);

		if (!preg_match('@^\s*(data(?=:)|[a-z][a-z0-9+.\-]+(?=://))@i', $filename, $m)) {
			return false;
		}

		return !in_array(strtolower($m[1]), array_map('strtolower', $this->getWhitelistedStreamWrappers()), true);
	}

	public function getWhitelistedStreamWrappers()
	{
		return array_diff($this->mpdf->whitelistStreamWrappers, ['phar']); // remove 'phar' (security issue)
	}

}
