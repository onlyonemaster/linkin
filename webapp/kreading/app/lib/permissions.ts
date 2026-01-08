// lib/permissions.ts - 권한 관리 시스템

/**
 * 권한 정의
 */
export const Permissions = {
  // 페이지 관리
  PAGES_READ: 'pages.read',
  PAGES_CREATE: 'pages.create',
  PAGES_UPDATE: 'pages.update',
  PAGES_DELETE: 'pages.delete',
  PAGES_PUBLISH: 'pages.publish',
  
  // 공지사항 관리
  NOTICES_READ: 'notices.read',
  NOTICES_CREATE: 'notices.create',
  NOTICES_UPDATE: 'notices.update',
  NOTICES_DELETE: 'notices.delete',
  NOTICES_PUBLISH: 'notices.publish',
  
  // 행사 관리
  EVENTS_READ: 'events.read',
  EVENTS_CREATE: 'events.create',
  EVENTS_UPDATE: 'events.update',
  EVENTS_DELETE: 'events.delete',
  EVENTS_PUBLISH: 'events.publish',
  
  // 사용자 관리
  USERS_READ: 'users.read',
  USERS_CREATE: 'users.create',
  USERS_UPDATE: 'users.update',
  USERS_DELETE: 'users.delete',
  
  // 파일 관리
  FILES_READ: 'files.read',
  FILES_UPLOAD: 'files.upload',
  FILES_DELETE: 'files.delete',
  
  // 설정 관리
  SETTINGS_READ: 'settings.read',
  SETTINGS_UPDATE: 'settings.update',
  
  // 메뉴 관리
  MENUS_READ: 'menus.read',
  MENUS_UPDATE: 'menus.update',
  
  // 시스템 관리
  SYSTEM_READ: 'system.read',
  SYSTEM_UPDATE: 'system.update',
  
  // 전체 권한
  ALL: '*',
} as const;

/**
 * 역할별 기본 권한
 */
export const RolePermissions: Record<string, string[]> = {
  super_admin: [Permissions.ALL],
  
  admin: [
    // 페이지
    Permissions.PAGES_READ,
    Permissions.PAGES_CREATE,
    Permissions.PAGES_UPDATE,
    Permissions.PAGES_DELETE,
    Permissions.PAGES_PUBLISH,
    // 공지사항
    Permissions.NOTICES_READ,
    Permissions.NOTICES_CREATE,
    Permissions.NOTICES_UPDATE,
    Permissions.NOTICES_DELETE,
    Permissions.NOTICES_PUBLISH,
    // 행사
    Permissions.EVENTS_READ,
    Permissions.EVENTS_CREATE,
    Permissions.EVENTS_UPDATE,
    Permissions.EVENTS_DELETE,
    Permissions.EVENTS_PUBLISH,
    // 사용자
    Permissions.USERS_READ,
    Permissions.USERS_UPDATE,
    // 파일
    Permissions.FILES_READ,
    Permissions.FILES_UPLOAD,
    Permissions.FILES_DELETE,
    // 메뉴
    Permissions.MENUS_READ,
    Permissions.MENUS_UPDATE,
  ],
  
  editor: [
    // 페이지
    Permissions.PAGES_READ,
    Permissions.PAGES_CREATE,
    Permissions.PAGES_UPDATE,
    // 공지사항
    Permissions.NOTICES_READ,
    Permissions.NOTICES_CREATE,
    Permissions.NOTICES_UPDATE,
    // 행사
    Permissions.EVENTS_READ,
    Permissions.EVENTS_CREATE,
    Permissions.EVENTS_UPDATE,
    // 파일
    Permissions.FILES_READ,
    Permissions.FILES_UPLOAD,
  ],
  
  reviewer: [
    // 페이지
    Permissions.PAGES_READ,
    Permissions.PAGES_PUBLISH,
    // 공지사항
    Permissions.NOTICES_READ,
    Permissions.NOTICES_PUBLISH,
    // 행사
    Permissions.EVENTS_READ,
    Permissions.EVENTS_PUBLISH,
    // 파일
    Permissions.FILES_READ,
  ],
  
  viewer: [
    // 읽기 전용
    Permissions.PAGES_READ,
    Permissions.NOTICES_READ,
    Permissions.EVENTS_READ,
    Permissions.FILES_READ,
  ],
};

/**
 * 권한 확인
 */
export function hasPermission(userRole: string, requiredPermission: string): boolean {
  const rolePermissions = RolePermissions[userRole] || [];
  
  // 전체 권한 확인
  if (rolePermissions.includes('*')) {
    return true;
  }
  
  // 와일드카드 권한 확인 (예: pages.*)
  const permissionParts = requiredPermission.split('.');
  if (permissionParts.length === 2) {
    const wildcardPermission = `${permissionParts[0]}.*`;
    if (rolePermissions.includes(wildcardPermission)) {
      return true;
    }
  }
  
  // 직접 권한 확인
  return rolePermissions.includes(requiredPermission);
}

/**
 * 여러 권한 확인 (OR 조건)
 */
export function hasAnyPermission(userRole: string, permissions: string[]): boolean {
  return permissions.some(permission => hasPermission(userRole, permission));
}

/**
 * 여러 권한 확인 (AND 조건)
 */
export function hasAllPermissions(userRole: string, permissions: string[]): boolean {
  return permissions.every(permission => hasPermission(userRole, permission));
}

/**
 * 권한 목록 조회
 */
export function getPermissions(userRole: string): string[] {
  return RolePermissions[userRole as keyof typeof RolePermissions] || [];
}

/**
 * 리소스 소유권 확인
 */
export function isResourceOwner(userId: number, resourceOwnerId: number): boolean {
  return userId === resourceOwnerId;
}

/**
 * 권한 또는 소유권 확인
 */
export function canAccessResource(
  userRole: string,
  userId: number,
  requiredPermission: string,
  resourceOwnerId?: number
): boolean {
  // 권한이 있으면 접근 허용
  if (hasPermission(userRole, requiredPermission)) {
    return true;
  }
  
  // 소유자인 경우 접근 허용
  if (resourceOwnerId !== undefined && isResourceOwner(userId, resourceOwnerId)) {
    return true;
  }
  
  return false;
}

/**
 * 권한 기반 필터링
 */
export function filterByPermission<T extends { created_by?: number }>(
  items: T[],
  userRole: string,
  userId: number,
  readPermission: string
): T[] {
  // 전체 읽기 권한이 있으면 모든 항목 반환
  if (hasPermission(userRole, readPermission)) {
    return items;
  }
  
  // 자신이 생성한 항목만 반환
  return items.filter(item => item.created_by === userId);
}

/**
 * 액션 권한 체크
 */
export interface ActionPermissions {
  canRead: boolean;
  canCreate: boolean;
  canUpdate: boolean;
  canDelete: boolean;
  canPublish: boolean;
}

export function getActionPermissions(
  userRole: string,
  resource: string
): ActionPermissions {
  return {
    canRead: hasPermission(userRole, `${resource}.read`),
    canCreate: hasPermission(userRole, `${resource}.create`),
    canUpdate: hasPermission(userRole, `${resource}.update`),
    canDelete: hasPermission(userRole, `${resource}.delete`),
    canPublish: hasPermission(userRole, `${resource}.publish`),
  };
}
