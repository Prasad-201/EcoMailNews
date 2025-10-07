
                
                tools: {
                    header: {
                        class: Header,
                    },
                    list: {
                        class: List,
                        inlineToolbar: true,
                    },
                    linkTool: {
                        class: LinkTool,
                    },
                    quote: {
                        class: Quote,
                    },
                    image: {
                        class: ImageTool,
                        config: {
                            additionalRequestHeaders: {
                                "X-CSRF-TOKEN": '{{csrf_token()}}',
                            },
                            endpoints: {
                                byFile: '{{ 
                                    request()->routeIs('admin.*') ? 
                                    route("admin.images.store") : 
                                    route("author.images.store")
                                }} ',
                            }
                        },
                        actions: [
                            {
                                name: 'new_button',
                                icon: '<svg>...</svg>',
                                title: 'New Button',
                                toggle: true,
                                action: (name) => {
                                    alert(`${name} button clicked`);
                                }
                            }
                        ]
                    }
                },