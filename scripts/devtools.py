#!/usr/local/munkireport/munkireport-python3

"""
Devtools for munkireport.
Will return all details about Xcode and other development tools
"""

import subprocess
import os
import plistlib
import sys
import platform
import re

def getDarwinVersion():
    """Returns the Darwin version."""
    # Catalina -> 10.15.7 -> 19.6.0 -> 19
    # os_version_tuple = platform.mac_ver()[0].split('.')
    # return int(os_version_tuple[1])
    darwin_version_tuple = platform.release().split('.')
    return int(darwin_version_tuple[0]) 

def get_dev_info():
    '''Uses system profiler to get dev tools for this machine.'''
    cmd = ['/usr/sbin/system_profiler', 'SPDeveloperToolsDataType', '-xml']
    proc = subprocess.Popen(cmd, shell=False, bufsize=-1,
                            stdin=subprocess.PIPE,
                            stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    (output, unused_error) = proc.communicate()
    try:
        try:
            plist = plistlib.readPlistFromString(output)
        except AttributeError as e:
            plist = plistlib.loads(output)
        # system_profiler xml is an array
        sp_dict = plist[0]
        items = sp_dict['_items'][0]
        return items
    except Exception:
        return {}

def get_additional_tools():

    # Create the variables
    xquartz = ''
    cli_tools = ''

    # Get XQuartz version, only for 10.6 (Darwin 10) and higher
    if getDarwinVersion() > 9:
        cmd = ['/usr/sbin/pkgutil', '--pkg-info=org.macosforge.xquartz.pkg']
        proc = subprocess.Popen(cmd, shell=False, bufsize=-1,
                                stdin=subprocess.PIPE,
                                stdout=subprocess.PIPE, stderr=subprocess.PIPE)
        (output, unused_error) = proc.communicate()
        for line in output.decode().splitlines():
            if "version: " in line:
                xquartz = line.split(' ')[1]
                break
            else:
                xquartz = ''

    # Get command lines tools version, different for 10.8 (Darwin 12) and below
    if getDarwinVersion() < 13:
        cmd = ['/usr/sbin/pkgutil', '--pkg-info=com.apple.pkg.DeveloperToolsCLI']
    else:
        cmd = ['/usr/sbin/pkgutil', '--pkg-info=com.apple.pkg.CLTools_Executables']
    proc = subprocess.Popen(cmd, shell=False, bufsize=-1,
                            stdin=subprocess.PIPE,
                            stdout=subprocess.PIPE, stderr=subprocess.PIPE)
    (output, unused_error) = proc.communicate()
    for line in output.decode().splitlines():
        if "version: " in line:
            cli_tools = line.split(' ')[1]
            break
        else:
            cli_tools = ''

    # Build list containing additional tools information
    items = {'cli_tools': cli_tools, 'xquartz': xquartz}
    return items

def flatten_dev_info(obj):
    '''Return array with objects with relevant keys'''

    out = {}
    for item in obj:
        if item == 'spdevtools_path':
            out['devtools_path'] = obj[item]
        elif item == 'spdevtools_version':
            out['devtools_version'] = obj[item]

        # Process each devtool app
        elif item == 'spdevtools_apps':
            for tool in obj['spdevtools_apps']:
                if tool == 'spinstruments_app':
                    out['instruments_version'] = obj['spdevtools_apps'][tool]
                elif tool == 'spxcode_app':
                    out['xcode_version'] = obj['spdevtools_apps'][tool]
                elif tool == 'spdashcode_app':
                    out['dashcode_version'] = obj['spdevtools_apps'][tool]
                elif tool == 'spib_app':
                    out['interface_builder_version'] = obj['spdevtools_apps'][tool]

        # Process each SDK
        elif item == 'spdevtools_sdks':
            for sdk in obj['spdevtools_sdks']:
                if sdk == 'iOS' or sdk == 'spios_sdks' or sdk == 'spiphoneos_sdks':                        
                    out['ios_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'iOS Simulator' or sdk == 'spiossim_sdks' or sdk == 'spiphonesim_sdks':
                    out['ios_simulator_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'macOS' or sdk == 'sposx_sdks' or sdk == 'spmacosx_sdks':
                    out['macos_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'tvOS':
                    out['tvos_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'tvOS Simulator':
                    out['tvos_simulator_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'watchOS':
                    out['watchos_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'watchOS Simulator':
                    out['watchos_simulator_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'iPadOS':
                    out['ipados_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))
                elif sdk == 'iPadOS Simulator':
                    out['ipados_simulator_sdks'] = ''.join('{} {}, '.format(key, val) for key, val in list(obj['spdevtools_sdks'][sdk].items()))

    return out
    
def merge_two_dicts(x, y):
    z = x.copy()
    z.update(y)
    return z

def main():
    """Main"""

    # Get results
    result = dict()
    info = get_dev_info()
    result = merge_two_dicts(get_additional_tools(), flatten_dev_info(info))

    # Write devtools results to cache
    cachedir = '%s/cache' % os.path.dirname(os.path.realpath(__file__))
    output_plist = os.path.join(cachedir, 'devtools.plist')
    try:
        plistlib.writePlist(result, output_plist)
    except:
        with open(output_plist, 'wb') as fp:
            plistlib.dump(result, fp, fmt=plistlib.FMT_XML)
#    print plistlib.writePlistToString(result)

if __name__ == "__main__":
    main()
