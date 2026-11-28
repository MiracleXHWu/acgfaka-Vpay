<?php
declare(strict_types=1);

namespace App\Pay\VmqPay\Impl;

use App\Util\Plugin;

/**
 * Class Signature
 * @package App\Pay\Kvmpay\Impl
 */
class Signature implements \App\Pay\Signature
{

    /**
     * @param mixed $str
     * @param string $local
     * @return bool
     */
    public static function safetyEquals(mixed $str, string $local): bool
    {
        if (!is_string($str) || $str === '') {
            return false;
        }

        return hash_equals($local, $str);
    }

    /**
     * 生成签名
     * @param array $data
     * @param string $key
     * @return string
     */
    public static function generateSignature(array $data, string $key): string
    {
        $str = "" . $data['payId'] . $data['type'] . $data['price'] . $data['reallyPrice'] . $key;
        return md5($str);
    }

    /**
     * @inheritDoc
     */
    public function verification(array $data, array $config): bool
    {
        //下单表单的签名是 md5(payId.type.price.key)，回调少了 reallyPrice 就和它完全一样，
        //所以 reallyPrice 必须是正数，各字段也只允许各自的字符，免得被挪位拼出同一个签名串
        foreach (['payId' => '/^[0-9A-Za-z_-]+$/D', 'type' => '/^\d+$/D', 'price' => '/^\d+(\.\d+)?$/D', 'reallyPrice' => '/^\d+(\.\d+)?$/D'] as $field => $pattern) {
            $value = $data[$field] ?? null;
            if (!is_string($value) && !is_int($value) && !is_float($value) || preg_match($pattern, (string)$value) !== 1) {
                return false;
            }
        }
        if ((float)$data['reallyPrice'] <= 0) {
            return false;
        }
        $sign = $data['sign'] ?? null;
        $generateSignature = $this->generateSignature($data, (string)$config['key']);
        if (!self::safetyEquals($sign, $generateSignature)) {
            return false;
        }
        return true;
    }
}