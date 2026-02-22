import React from 'react';
import ReactDOM from 'react-dom';
import { ZoomMtg } from '@zoom/meetingsdk';
import './styles.css';

// Zoom Meeting SDK Test Component
class ZoomMeetingTest extends React.Component {
  constructor(props) {
    super(props);
    this.state = {
      logs: [],
      status: 'Ready to test Zoom Meeting SDK...',
      statusType: 'info'
    };
  }

  componentDidMount() {
    this.log('🚀 Zoom Meeting SDK Test - Webpack Setup');
    this.log('📍 Sprint 0: Remote Control Verification');
    this.log('');
    this.log('🎯 Click "Test Meeting SDK" to begin');
  }

  log = (message, type = 'info') => {
    const timestamp = new Date().toLocaleTimeString();
    this.setState(prevState => ({
      logs: [...prevState.logs, { timestamp, message, type }]
    }));
    console.log(`[${timestamp}] ${message}`);
  }

  updateStatus = (message, type = 'info') => {
    this.setState({ status: message, statusType: type });
  }

  testMeetingSDK = async () => {
    this.log('🔄 Testing Zoom Meeting SDK with webpack...');
    this.updateStatus('Testing SDK...', 'warning');

    try {
      // Check if ZoomMtg is available
      if (typeof ZoomMtg === 'undefined') {
        this.log('❌ ZoomMtg is undefined');
        this.updateStatus('❌ SDK not loaded', 'error');
        return;
      }

      this.log('✅ ZoomMtg is available!');
      this.log(`📋 Type: ${typeof ZoomMtg}`);

      // Get all methods
      const allMethods = Object.getOwnPropertyNames(ZoomMtg);
      this.log(`📋 Total methods: ${allMethods.length}`);

      // Look for remote control methods
      const remoteMethods = allMethods.filter(m => 
        m.toLowerCase().includes('remote') || 
        m.toLowerCase().includes('control')
      );

      this.log(`📋 Remote/Control methods: ${remoteMethods.join(', ') || 'None found'}`);

      // Test for critical remote control methods
      const criticalMethods = [
        'requestRemoteControl',
        'giveRemoteControl',
        'startRemoteControl',
        'stopRemoteControl',
        'grantRemoteControl',
        'revokeRemoteControl',
        'inMeetingServiceListener'
      ];

      let foundCritical = 0;
      this.log('');
      this.log('🔍 Checking critical remote control methods:');
      
      criticalMethods.forEach(method => {
        if (typeof ZoomMtg[method] === 'function') {
          this.log(`✅ ${method}`, 'success');
          foundCritical++;
        } else {
          this.log(`❌ ${method}`, 'error');
        }
      });

      // FINAL VERDICT
      this.log('');
      if (foundCritical > 0) {
        this.log(`🎉 SUCCESS: Found ${foundCritical} remote control methods!`, 'success');
        this.updateStatus(`🎉 REMOTE CONTROL SUPPORTED! (${foundCritical} methods)`, 'success');
        this.log('🎯 FINAL VERDICT: Meeting SDK HAS remote control!');
        this.log('🎹 Music tutoring can proceed with Meeting SDK!');
      } else {
        this.log('❌ No remote control methods found', 'error');
        this.updateStatus('❌ Remote control NOT supported', 'error');
        this.log('🎯 FINAL VERDICT: Neither Zoom SDK supports remote control');
        this.log('⚠️ Music tutoring needs hybrid solution');
      }

    } catch (error) {
      this.log(`❌ Test failed: ${error.message}`, 'error');
      this.updateStatus('❌ Test failed', 'error');
    }
  }

  clearLogs = () => {
    this.setState({ logs: [], status: 'Ready to test...', statusType: 'info' });
  }

  render() {
    const { logs, status, statusType } = this.state;

    return (
      <div className="container">
        <h1>🎯 Zoom Meeting SDK Test</h1>
        <p><strong>Webpack Setup</strong> - Proper environment for Meeting SDK</p>

        <div className="test-section">
          <h2>🚀 Test</h2>
          <button onClick={this.testMeetingSDK}>Test Meeting SDK Remote Control</button>
          <button onClick={this.clearLogs}>Clear Results</button>
        </div>

        <div className="test-section">
          <h2>📊 Status</h2>
          <div className={`status ${statusType}`}>
            {status}
          </div>
        </div>

        <div className="results">
          {logs.map((log, index) => (
            <div key={index} className={`log-entry ${log.type}`}>
              [{log.timestamp}] {log.message}
            </div>
          ))}
        </div>
      </div>
    );
  }
}

// Render the app
ReactDOM.render(<ZoomMeetingTest />, document.getElementById('root'));
