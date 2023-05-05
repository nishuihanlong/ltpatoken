# ltpatoken

## 介绍
主要是解析或生成ltpatoken，php8.1版本验证通过

## LtpaToken组成原理

通过了解LtpaToken的组成原理，我们就可以自己编码生成和解析LtpaToken了。首先一个LtpaToken的合成公式如下：

[token] = BASE64([header][creation time][expiration time][username][SHA-1 hash])

解释：

Header:  LtpaToken 版本（长度4），Domino的固定为[0x00][0x01][0x02][0x03]

Creation time: 创建时间戳（长度8），格式为Unix time比如[2010-03-12 00:21:49]为4B99189D

expiration time：过期时间戳（长度8） 同上

username： 用户名（长度不定）

SHA-1 hash：SHA-1校验和（长度20）

如下图：

![SHA1校验和](https://gitee.com/nishuihanlong/ltpatoken/raw/master/src/image/%E5%9B%BE%E7%89%871.png)

上面的SHA-1校验和，又是由前面所说的密钥和其余的Token资料合并而成，合成公式如下：

[SHA-1 hash] = SHA-1([header][creation time][expiration time][username][shared secret])  

解释：  
shared secret:  共享密钥，即KK控制台SSO中配置的秘钥，使用时需要先经过Base64解码，再参与计算。  

校验和的计算规则如下图：  
![Token](https://gitee.com/nishuihanlong/ltpatoken/raw/master/src/image/%E5%9B%BE%E7%89%872.png)

所以，如果有人篡改了Token，那校验和就与修改后的Token匹配不上了，这样Token一旦生成，有人想要修改它的信息，比如改成别的用户名，是不可能的。  

## 注意 
1.token是否被篡改  
2.token是否已经过期  
3.从token中获取用户登录名  

## 用法 
```
use Nishuihanlong\Ltpatoken;

$ltpatoken = new Ltpatoken();
//$secretKey为密钥
$token = $ltpatoken->genToken($secretKey);
//$cookie为获取到的cookie
$loginName = $ltpatoken->parseToken($cookie);
```