const { contextBridge } = require('electron');
contextBridge.exposeInMainWorld('vihanApp', {
  platform: process.platform,
  version: '1.0.0'
});