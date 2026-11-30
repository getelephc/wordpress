<?php

// Exercise the complete hook implementation after the real WordPress bootstrap.
global $wp_aot_cursor_hook, $wp_aot_cursor_callbacks, $wp_aot_cursor_state;
$results = array();
$wp_aot_cursor_hook = null;
$wp_aot_cursor_callbacks = array();
$wp_aot_cursor_state = array();
function wp_aot_cursor_added_callback( $value ) {
    global $wp_aot_cursor_hook, $wp_aot_cursor_state;
    $wp_aot_cursor_state['events'][] = array(
        'added',
        $wp_aot_cursor_state['added'],
        $wp_aot_cursor_state['depth'],
        $wp_aot_cursor_hook->current_priority(),
    );
    return $value . ':added';
}
function wp_aot_cursor_callback( $value, int $priority ) {
    global $wp_aot_cursor_hook, $wp_aot_cursor_callbacks, $wp_aot_cursor_state;
    $wp_aot_cursor_state['events'][] = array(
        $priority,
        $wp_aot_cursor_state['depth'],
        $wp_aot_cursor_hook->current_priority(),
    );
    if ( $priority === $wp_aot_cursor_state['trigger'] && ! $wp_aot_cursor_state['changed'] ) {
        $wp_aot_cursor_state['changed'] = true;
        $wp_aot_cursor_hook->add_filter(
            'cursor',
            'wp_aot_cursor_added_callback',
            $wp_aot_cursor_state['added'],
            1
        );
        if ( null !== $wp_aot_cursor_state['removed'] ) {
            $wp_aot_cursor_hook->remove_filter(
                'cursor',
                $wp_aot_cursor_callbacks[ $wp_aot_cursor_state['removed'] ],
                $wp_aot_cursor_state['removed']
            );
        }
        if ( $wp_aot_cursor_state['recursive'] ) {
            ++$wp_aot_cursor_state['depth'];
            $value = $wp_aot_cursor_hook->apply_filters( $value . ':nested', array( $value . ':nested' ) );
            --$wp_aot_cursor_state['depth'];
        }
    }
    return $value . ':' . $priority;
}
function wp_aot_cursor_negative_callback( $value ) {
    return wp_aot_cursor_callback( $value, -10 );
}
function wp_aot_cursor_zero_callback( $value ) {
    return wp_aot_cursor_callback( $value, 0 );
}
function wp_aot_cursor_positive_callback( $value ) {
    return wp_aot_cursor_callback( $value, 10 );
}
foreach ( array( -10, 0, 10 ) as $trigger ) {
    foreach ( array( -20, -10, 0, 5, 10, 20 ) as $added ) {
        foreach ( array( null, -10, 0, 10 ) as $removed ) {
            foreach ( array( false, true ) as $recursive ) {
                $hook = new WP_Hook();
                $wp_aot_cursor_callbacks = array();
                $wp_aot_cursor_state = array(
                    'events' => array(),
                    'changed' => false,
                    'depth' => 0,
                    'trigger' => $trigger,
                    'added' => $added,
                    'removed' => $removed,
                    'recursive' => $recursive,
                );
                $wp_aot_cursor_hook = $hook;
                foreach ( array( -10, 0, 10 ) as $priority ) {
                    if ( -10 === $priority ) {
                        $wp_aot_cursor_callbacks[ $priority ] = 'wp_aot_cursor_negative_callback';
                    } elseif ( 0 === $priority ) {
                        $wp_aot_cursor_callbacks[ $priority ] = 'wp_aot_cursor_zero_callback';
                    } else {
                        $wp_aot_cursor_callbacks[ $priority ] = 'wp_aot_cursor_positive_callback';
                    }
                    $hook->add_filter( 'cursor', $wp_aot_cursor_callbacks[ $priority ], $priority, 1 );
                }
                $first = $hook->apply_filters( 'first', array( 'first' ) );
                $second = $hook->apply_filters( 'second', array( 'second' ) );
                $iteration = array();
                foreach ( $hook as $priority => $callbacks_at_priority ) {
                    $iteration[] = array( $priority, count( $callbacks_at_priority ) );
                }
                $results[] = array( $first, $second, $wp_aot_cursor_state['events'], $hook->current_priority(), $iteration );
                $hook->remove_all_filters();
                $wp_aot_cursor_hook = null;
                $wp_aot_cursor_callbacks = array();
                $wp_aot_cursor_state = array();
            }
        }
    }
}

$hook = new WP_Hook();
$hook->add_filter( 'direct', 'strtoupper', 5, 1 );
$hook->add_filter( 'direct', 'strtolower', 20, 1 );
$hook->rewind();
$results[] = array( $hook->key(), array_keys( $hook->current() ), array_keys( $hook->next() ), $hook->key() );
$results[] = array( $hook->next(), $hook->valid(), $hook->key() );
$hook->rewind();
$results[] = array( $hook->valid(), $hook->key(), array_keys( $hook->current() ) );

return $results;
