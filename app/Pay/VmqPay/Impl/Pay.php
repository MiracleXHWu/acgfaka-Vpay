<?php
declare(strict_types=1);

namespace App\Pay\VmqPay\Impl;

use App\Entity\PayEntity;
use App\Pay\Base;
use Kernel\Exception\JSONException;
    /**
     * 获取URL地址
     * @return string
     */
    function getUrl(): string
    {
        if (strtolower((string)$_SERVER["HTTPS"]) == "on") {
            $_SERVER['REQUEST_SCHEME'] = "https";
        } elseif (!isset($_SERVER['REQUEST_SCHEME'])) {
            $_SERVER['REQUEST_SCHEME'] = "http";
        }
        return $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
    }
/**
 * Class Pay
 * @package App\Pay\Kvmpay\Impl
 */
class Pay extends Base implements \App\Pay\Pay
{

    /**
     * @return PayEntity
     * @throws \Kernel\Exception\JSONException
     */
    public function trade(): PayEntity
    {

        if (!$this->config['url']) {
            throw new JSONException("请配置V免签请求地址");
        }
        $appKey=$this->config['key'];
        if (!$appKey) {
            throw new JSONException("请配置V免签通信密钥");
        }

        // 新版网关（云雀等）下单必须携带商户标识，否则返回“你正在使用旧版V免签参数，请新增参数：appId 或 pid”
        $appId = trim((string)($this->config['appId'] ?? ''));
        if ($appId === '') {
            $appId = trim((string)($this->config['pid'] ?? ''));
        }
        if ($appId === '') {
            throw new JSONException("请配置V免签商户ID（appId），新版网关必填");
        }

        $param = [
            'payId' => $this->tradeNo,
            'appId' => $appId,
            'type' => $this->code,
            'price' => $this->amount,
            'notifyUrl' => $this->callbackUrl,
            'returnUrl' => $this->returnUrl,
            'isHtml' => 1,
        ];

        // 签名串只含 payId+type+price+key，appId 不参与签名（已对云雀实测确认）
        $param['sign'] = md5($param['payId'].$param['type'].$param['price'].$appKey);
        $payEntity = new PayEntity();
        $payEntity->setType(self::TYPE_SUBMIT);
        $payEntity->setOption($param);
        $payEntity->setUrl(trim($this->config['url'], "/") . "/createOrder");
        return $payEntity;
    }
}