# 从 1.2 升级到 1.3

## 实体

- `Siganushka\UserBundle\Entity\User` 更名为 `AbstractUser`，并改为映射超类
- `Siganushka\UserBundle\Entity\UserLogin` 更名为 `AbstractUserLogin`，并改为映射超类

  组件不再提供可直接使用的实体，需要项目自行继承：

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

- `AbstractUser` 的 `logins` 关联指向 `AbstractUserLogin`，两个实体必须同时继承，否则映射校验失败
- 原 `UserLogin` 上的 `readOnly` 设定不再内置，如需只读语义请在自定义实体上声明：

  ```php
  #[ORM\Entity(repositoryClass: UserLoginRepository::class, readOnly: true)]
  class UserLogin extends AbstractUserLogin
  {
  }
  ```

## 配置

- `siganushka_user.user_class` 改为必填
- 新增必填配置项 `siganushka_user.user_login_class`

  ```yaml
  # ./config/packages/siganushka_user.yaml

  siganushka_user:
      user_class: App\Entity\User
      user_login_class: App\Entity\UserLogin
  ```

  缺任意一项都会导致容器编译失败（缺少必填项），配置值需分别继承 `AbstractUser` 与 `AbstractUserLogin`。

## 控制器与路由

- 控制器参数类型由实体改为抽象类（`AbstractUser`），自定义实体必须继承 `AbstractUser` 才能被路由参数正常解析
- 列表接口新增查询参数：`identifier`（模糊）、`enabled`、`createdAt` 区间（`startAt` / `endAt`），分页参数为 `page` 与 `size`

## 依赖

- `siganushka/generic-bundle` 升级到 `^1.3`
- `siganushka/doctrine-contracts` 升级到 `^1.3`（实体继续使用其 `EnableTrait`、`TimestampableTrait`、`CreatableTrait`）
- 新增显式依赖 `doctrine/doctrine-bundle: ^2.18|^3.0`
