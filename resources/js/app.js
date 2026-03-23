import './bootstrap';

import React from 'react';
import { createRoot } from 'react-dom/client';
import ProductCatalog from './components/ProductCatalog';
import SellerDashboard from './components/SellerDashboard';
import SellerProductsPage from './components/SellerProductsPage';
import SellerOrdersPage from './components/SellerOrdersPage';
import AdminDashboard from './components/AdminDashboard';
import AdminUsersPage from './components/AdminUsersPage';
import AdminProductsPage from './components/AdminProductsPage';
import AdminOrdersPage from './components/AdminOrdersPage';
import AdminCartsPage from './components/AdminCartsPage';
import AdminPaymentsPage from './components/AdminPaymentsPage';
import AdminInquiriesPage from './components/AdminInquiriesPage';

const mountReactComponent = (elementId, Component) => {
	const element = document.getElementById(elementId);
	if (!element) {
		return;
	}

	const props = JSON.parse(element.dataset.props || '{}');
	createRoot(element).render(React.createElement(Component, props));
};

mountReactComponent('product-catalog-react', ProductCatalog);
mountReactComponent('seller-dashboard-react', SellerDashboard);
mountReactComponent('seller-products-react', SellerProductsPage);
mountReactComponent('seller-orders-react', SellerOrdersPage);
mountReactComponent('admin-dashboard-react', AdminDashboard);
mountReactComponent('admin-users-react', AdminUsersPage);
mountReactComponent('admin-products-react', AdminProductsPage);
mountReactComponent('admin-orders-react', AdminOrdersPage);
mountReactComponent('admin-carts-react', AdminCartsPage);
mountReactComponent('admin-payments-react', AdminPaymentsPage);
mountReactComponent('admin-inquiries-react', AdminInquiriesPage);
