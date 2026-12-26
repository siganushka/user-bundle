# 更新日志

## 1.4.0 (未发布)

### 变更

- 用户列表接口改为向分页器传递 `Query`（而非 `QueryBuilder`），使 `UserRepository::prepareQuery()` 钩子生效

### 弃用

- `UserRepository::createQueryBuilderFromDto()`，改用 `createQueryBuilderWithQueryDto()`，将在 2.0 移除
