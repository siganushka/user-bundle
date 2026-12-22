# 更新日志

## 1.3.0 (2026-12-22)

### 新增

- `Dto\UserQueryDto`，用户列表支持按帐号模糊、启用状态与创建时间区间筛选
- `Repository\UserLoginRepository`，登录记录仓库
- 列表接口支持显式分页参数（`page`、`size`）

### 变更

- `Entity\User` 更名为 `AbstractUser`，并改为映射超类，由项目自行继承实现
- `Entity\UserLogin` 更名为 `AbstractUserLogin`，并改为映射超类，由项目自行继承实现
- 实体不再使用 `ResourceTrait`，主键 `id` 直接在抽象实体中声明
- `UserLogin` 的 `readOnly` 设定不再内置
- 配置项 `user_class` 改为必填，新增必填配置项 `user_login_class`
- `getUserIdentifier()` 使用 `spl_object_id()` 生成未持久化用户标识
- 兼容 `Symfony` 7.4 / 8.0 的 `UserInterface`，`eraseCredentials()` 标记为废弃
- 依赖 `siganushka/generic-bundle: ^1.3` 与 `siganushka/doctrine-contracts: ^1.3`
- 显式依赖 `doctrine/doctrine-bundle: ^2.18|^3.0`

### 修复

- 路由属性加载器在不同 `Symfony` 版本间的兼容问题
- 混合配置（`true` 与数组并存）的解析
- 测试忽略间接依赖的 `deprecation` 提示
