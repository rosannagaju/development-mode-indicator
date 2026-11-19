import { createRoot } from '@wordpress/element';
import App from './App';
import './styles/dmidt-admin.scss';

const root = document.getElementById( 'dmidt-admin-app' );

if ( root ) {
	createRoot( root ).render( <App /> );
}
