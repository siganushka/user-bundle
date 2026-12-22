# User Bundle for symfony

[![Build Status](https://github.com/siganushka/user-bundle/actions/workflows/ci.yaml/badge.svg)](https://github.com/siganushka/user-bundle/actions/workflows/ci.yaml)
[![Latest Stable Version](https://poser.pugx.org/siganushka/user-bundle/v/stable)](https://packagist.org/packages/siganushka/user-bundle)
[![Latest Unstable Version](https://poser.pugx.org/siganushka/user-bundle/v/unstable)](https://packagist.org/packages/siganushka/user-bundle)
[![License](https://poser.pugx.org/siganushka/user-bundle/license)](https://packagist.org/packages/siganushka/user-bundle)

用户模块组件：用户与登录记录实体、CRUD 接口、安全校验器、注册与改密表单以及一组控制台命令。

### 安装

```bash
$ composer require siganushka/user-bundle
```

### 配置

```yaml
# ./config/packages/siganushka_user.yaml

siganushka_user:
    user_class: App\Entity\User
    user_login_class: App\Entity\UserLogin
    identifier_type: Siganushka\UserBundle\Identifier\IdentifierType
    password_strength_min_score: 1
```

- `user_class`：用户实体类，必填，需继承 `Siganushka\UserBundle\Entity\AbstractUser`
- `user_login_class`：登录记录实体类，必填，需继承 `Siganushka\UserBundle\Entity\AbstractUserLogin`
- `identifier_type`：帐号表单类型，内置 `IdentifierType`（4-32 位文本）、`EmailIdentifierType`、`PhoneNumberIdentifierType`
- `password_strength_min_score`：密码强度下限，取值为 `-1`、`1`、`2`、`3`、`4`；`-1` 时退化为 6-32 位长度校验

### 实体

组件只提供映射超类，需要在项目中继承：

```php
// ./src/Entity/User.php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Siganushka\UserBundle\Entity\AbstractUser;
use Siganushka\UserBundle\Repository\UserRepository;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User extends AbstractUser
{
}
```

```php
// ./src/Entity/UserLogin.php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Siganushka\UserBundle\Entity\AbstractUserLogin;
use Siganushka\UserBundle\Repository\UserLoginRepository;

#[ORM\Entity(repositoryClass: UserLoginRepository::class)]
class UserLogin extends AbstractUserLogin
{
}
```

更新数据库结构：

```bash
$ php bin/console doctrine:schema:update --force
```

### 安全

内置两个用户校验器，按需配置到防火墙：

```yaml
# ./config/packages/security.yaml

security:
    firewalls:
        main:
            user_checker: Siganushka\UserBundle\Security\Core\User\EnabledUserChecker
```

- `EnabledUserChecker`：用户未启用时抛出 `DisabledException`
- `ExpiredUserChecker`：用户已过期时抛出 `AccountExpiredException`（用户实体需实现 `ExpirableInterface`）

登录成功时会自动写入登录记录（客户端 IP、User-Agent、认证器），可通过 `$user->getLogins()` 获取。

### 路由

```yaml
# ./config/routes.yaml

siganushka_user:
    resource: "@SiganushkaUserBundle/config/routes.php"
    prefix: /api
    stateless: true
```

| 方法             | 路径                        | 说明                               |
| ---------------- | --------------------------- | ---------------------------------- |
| `GET`            | `/users`                    | 用户列表，支持 `identifier`、`enabled`、`createdAt`、`page`、`size` |
| `POST`           | `/users`                    | 创建用户                           |
| `GET`            | `/users/{id}`               | 用户详情                           |
| `PUT` / `PATCH`  | `/users/{id}`               | 更新用户                           |
| `DELETE`         | `/users/{id}`               | 删除用户                           |
| `GET`            | `/users/{id}/logins`        | 登录记录列表                       |

> `identifier` 为模糊匹配，`createdAt` 支持 `startAt` 与 `endAt` 区间。

### 表单

- `RegistrationType`：帐号 + 密码（新建时密码必填）
- `UserType`：在 `RegistrationType` 基础上增加启用状态
- `ChangePasswordType`：当前密码校验 + 新密码
- `ResetPasswordType`：仅新密码

### 命令

```bash
$ php bin/console siganushka:user:create          # 交互式创建用户
$ php bin/console siganushka:user:enable {identifier}
$ php bin/console siganushka:user:disable {identifier}
$ php bin/console siganushka:user:reset-password {identifier} {password}
$ php bin/console siganushka:user:delete {identifier}
```
