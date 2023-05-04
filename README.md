# ltpatoken

#### 介绍
ltpatoken解析与生成

一、  LtpaToken组成原理

通过了解LtpaToken的组成原理，我们就可以自己编码生成和解析LtpaToken了。首先一个LtpaToken的合成公式如下：

[token] = BASE64([header][creation time][expiration time][username][SHA-1 hash])

解释：

n         Header:  LtpaToken 版本（长度4），Domino的固定为[0x00][0x01][0x02][0x03]

n         Creation time: 创建时间戳（长度8），格式为Unix time比如[2010-03-12 00:21:49]为4B99189D

n         expiration time：过期时间戳（长度8） 同上

n         username： 用户名（长度不定）

n         SHA-1 hash：SHA-1校验和（长度20）

如下图：

 

上面的SHA-1校验和，又是由前面所说的密钥和其余的Token资料合并而成，合成公式如下：

[SHA-1 hash] = SHA-1([header][creation time][expiration time][username][shared secret])

所以，如果有人篡改了Token，那校验和就与修改后的Token匹配不上了，这样Token一旦生成，有人想要修改它的信息，比如改成别的用户名，是不可能的。