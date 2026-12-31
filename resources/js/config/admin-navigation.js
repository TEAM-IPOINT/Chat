
export const adminNavigation = [
    {
        title: 'Dashboard',
        icon: 'LayoutDashboard',
        items: [
            {
                label: 'Executive Overview',
                href: '/dashboard',
                permission: 'dashboard.view',
            },
        ],
    },
    {
        title: 'User Management',
        icon: 'Users',
        items: [
            { label: 'All Users', href: '/admin/users', permission: 'users.view' },
            { label: 'User Roles', href: '/admin/roles', permission: 'roles.view' },
            { label: 'Roles & Permissions', href: '/admin/permissions', permission: 'roles.manage' },
            { label: 'User Activity', href: '/admin/user-activity', permission: 'audit.view' },
            { label: 'Suspended Accounts', href: '/admin/users/suspended', permission: 'users.view' },
        ],
    },
    {
        title: 'Vendors & Stores',
        icon: 'Store',
        items: [
            { label: 'All Vendors', href: '/admin/vendors', permission: 'vendors.view' },
            { label: 'Pending Verification', href: '/admin/vendors/pending', permission: 'vendors.view' },
            { label: 'Verified Vendors', href: '/admin/vendors/verified', permission: 'vendors.view' },
            { label: 'Rejected Applications', href: '/admin/vendors/rejected', permission: 'vendors.view' },
            { label: 'Suspended Vendors', href: '/admin/vendors/suspended', permission: 'vendors.view' },
            { label: 'Store Profiles', href: '/admin/stores', permission: 'stores.view' },
            { label: 'Vendor Documents', href: '/admin/vendor-documents', permission: 'vendors.view' },
        ],
    },
    {
        title: 'Customers',
        icon: 'UserRound',
        items: [
            { label: 'All Customers', href: '/admin/customers', permission: 'users.view' },
            { label: 'Customer Activity', href: '/admin/customers/activity', permission: 'users.view' },
        ],
    },
    {
        title: 'Products & Inventory',
        icon: 'Package',
        items: [
            { label: 'All Products', href: '/admin/products', permission: 'products.view' },
            { label: 'Add New Product', href: '/admin/products/create', permission: 'products.create' },
            { label: 'Pending Product Approval', href: '/admin/products/pending', permission: 'products.approve' },
            { label: 'Inventory Management', href: '/admin/inventory', permission: 'inventory.manage' },
            { label: 'Low Stock Products', href: '/admin/inventory/low-stock', permission: 'inventory.manage' },
        ],
    },
    {
        title: 'Categories & Brands',
        icon: 'Tags',
        items: [
            { label: 'Main Categories', href: '/admin/categories', permission: 'categories.manage' },
            { label: 'Product Brands', href: '/admin/brands', permission: 'brands.manage' },
        ],
    },
    {
        title: 'Orders',
        icon: 'ShoppingCart',
        items: [
            { label: 'All Orders', href: '/admin/orders', permission: 'orders.view' },
        ],
    },
    {
        title: 'Deliveries & Logistics',
        icon: 'Truck',
        items: [
            { label: 'All Deliveries', href: '/admin/deliveries', permission: 'deliveries.view' },
            { label: 'Assign Delivery', href: '/admin/deliveries/assign', permission: 'deliveries.assign' },
        ],
    },
    {
        title: 'Delivery Agents',
        icon: 'Bike',
        items: [
            { label: 'All Delivery Agents', href: '/admin/delivery-agents', permission: 'deliveries.view' },
        ],
    },
    {
        title: 'Payments & Transactions',
        icon: 'CreditCard',
        items: [
            { label: 'Payments', href: '/admin/payments', permission: 'payments.view' },
        ],
    },
    {
        title: 'Settlements & Payouts',
        icon: 'Wallet',
        items: [
            { label: 'Settlements', href: '/admin/settlements', permission: 'settlements.view' },
        ],
    },
    {
        title: 'Disputes & Refunds',
        icon: 'ShieldCheck',
        items: [
            { label: 'Disputes', href: '/admin/disputes', permission: 'disputes.view' },
            { label: 'Refunds', href: '/admin/refunds', permission: 'refunds.process' },
        ],
    },
    {
        title: 'Reports & Analytics',
        icon: 'ChartNoAxesCombined',
        items: [
            { label: 'Reports', href: '/admin/reports', permission: 'reports.view' },
        ],
    },
    {
        title: 'Notifications',
        icon: 'Bell',
        items: [
            { label: 'Notification Centre', href: '/admin/notifications', permission: 'support.view' },
        ],
    },
    {
        title: 'System Settings',
        icon: 'Settings',
        items: [
            { label: 'Platform Settings', href: '/admin/settings', permission: 'settings.manage' },
        ],
    },
    {
        title: 'Audit Logs',
        icon: 'FileText',
        items: [
            { label: 'Audit Logs', href: '/admin/audit-logs', permission: 'audit.view' },
        ],
    },
];
